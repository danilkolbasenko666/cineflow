<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Шаг 1: Выбор услуги
     */
    public function create(Request $request, User $author)
    {
        abort_unless($author->role === 'author', 404);

        $author->load(['services.category']);

        $selectedServiceId = (int) $request->query('service_id', 0) ?: null;
        $step = (int) $request->query('step', 1);

        // Готовим массив услуг для JS (в контроллере, не в шаблоне)
        $servicesData = $author->services->map(fn($s) => [
            'id'          => $s->id,
            'title'       => $s->title,
            'description' => $s->description,
            'price'       => (float) $s->price,
            'duration'    => $s->duration_hours,
        ])->values()->all();

        $availabilityUrl = route('bookings.availability', $author);

        return view('bookings.create', compact(
            'author',
            'selectedServiceId',
            'step',
            'servicesData',
            'availabilityUrl'
        ));
    }

    /**
     * Получение свободных слотов для автора на дату (AJAX)
     */
    public function availability(Request $request, User $author)
    {
        $date = $request->query('date');
        $serviceId = $request->query('service_id');

        if (!$date) {
            return response()->json(['slots' => []]);
        }

        // Базовые слоты (можно расширить через настройки автора)
        $allSlots = ['10:00', '13:00', '17:00', '19:00'];

        // Занятые слоты на эту дату
        $busySlots = Booking::where('author_id', $author->id)
            ->whereDate('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('booking_time')
            ->map(fn($t) => substr($t, 0, 5))
            ->toArray();

        // Длительность услуги (в часах)
        $duration = 2;
        if ($serviceId) {
            $service = Service::find($serviceId);
            if ($service) {
                $duration = $service->duration_hours;
            }
        }

        // Фильтруем слоты: убираем занятые и те, что конфликтуют по длительности
        $freeSlots = array_filter($allSlots, function ($slot) use ($busySlots, $duration, $date, $author) {
            $slotTime = strtotime($slot);
            for ($h = 0; $h < $duration; $h++) {
                $checkTime = date('H:i', strtotime("+$h hours", $slotTime));
                if (in_array($checkTime, $busySlots)) {
                    return false;
                }
            }
            return true;
        });

        return response()->json([
            'slots' => array_values($freeSlots),
            'duration' => $duration,
        ]);
    }

    /**
     * Сохранение бронирования
     */
    public function store(Request $request, User $author)
    {
        $validated = $request->validate([
            'service_id'     => 'required|exists:services,id',
            'booking_date'   => 'required|date|after_or_equal:today',
            'booking_time'   => 'required|date_format:H:i',
            'brief'          => 'nullable|string|max:1000',
            'location'       => 'nullable|string|max:255',
            'payment_method' => 'required|in:card',
            'terms_accepted' => 'required|accepted',
        ]);

        // Проверка, что услуга принадлежит этому автору
        $service = Service::where('id', $validated['service_id'])
            ->where('user_id', $author->id)
            ->firstOrFail();

        // Проверка занятости слота
        $exists = Booking::where('author_id', $author->id)
            ->whereDate('booking_date', $validated['booking_date'])
            ->where('booking_time', $validated['booking_time'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['booking_time' => 'Этот слот уже занят. Выберите другое время.']);
        }

        // Расчёт предоплаты (25% от суммы)
        $prepayment = round($service->price * 0.25, 2);
        $remaining = $service->price - $prepayment;

        DB::beginTransaction();
        try {
            $booking = Booking::create([
                'booking_number' => 'CF-' . now()->format('dmy'),
                'client_id'      => auth()->id() ?? 1, // TODO: заменить на реального клиента
                'author_id'      => $author->id,
                'service_id'     => $service->id,
                'booking_date'   => $validated['booking_date'],
                'booking_time'   => $validated['booking_time'],
                'status'         => 'pending',
                'brief'          => $validated['brief'] ?? null,
                'location'       => $validated['location'] ?? null,
                'total_price'    => $service->price,
                'prepayment'     => $prepayment,
                'remaining'      => $remaining,
                'payment_method' => $validated['payment_method'],
                'terms_accepted' => true,
            ]);

            DB::commit();

            return redirect()->route('bookings.success', $booking->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Ошибка при создании брони: ' . $e->getMessage()]);
        }
    }

    /**
     * Экран успешного бронирования
     */
    public function success(Booking $booking)
    {
        $booking->load(['author', 'service']);
        return view('bookings.success', compact('booking'));
    }
}