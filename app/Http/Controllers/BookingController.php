<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Выбор услуги (stepper 1–4 на одном URL)
     */
    public function create(Request $request, User $author)
    {
        abort_unless($author->role === 'author', 404);

        $author->load(['services.category']);

        $selectedServiceId = (int) $request->query('service_id', 0) ?: null;
        $step = (int) $request->query('step', 1);

        $servicesData = $author->services->map(fn($s) => [
            'id'          => $s->id,
            'title'       => $s->title,
            'description' => $s->description,
            'price'       => (float) $s->price,
            'duration'    => $s->duration_hours,
        ])->values()->all();

        $availabilityUrl = route('bookings.availability', $author);

        // Возвращаем старые значения (если вернулись с ошибкой валидации)
        $old = $request->old();

        return view('bookings.create', compact(
            'author',
            'selectedServiceId',
            'step',
            'servicesData',
            'availabilityUrl',
            'old'
        ));
    }

    /**
     * Свободные слоты (AJAX)
     */
    public function availability(Request $request, User $author)
    {
        $date = $request->query('date');
        $serviceId = $request->query('service_id');

        if (!$date) {
            return response()->json(['slots' => []]);
        }

        $allSlots = ['10:00', '13:00', '17:00', '19:00'];

        $busySlots = Booking::where('author_id', $author->id)
            ->whereDate('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('booking_time')
            ->map(fn($t) => substr($t, 0, 5))
            ->toArray();

        $duration = 2;
        if ($serviceId) {
            $service = Service::find($serviceId);
            if ($service) {
                $duration = $service->duration_hours;
            }
        }

        $freeSlots = array_filter($allSlots, function ($slot) use ($busySlots, $duration) {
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
            'booking_date'   => 'required|date',
            'booking_time'   => 'required',
            'brief'          => 'nullable|string|max:1000',
            'location'       => 'nullable|string|max:255',
            'payment_method' => 'nullable|in:card',
            'terms_accepted' => 'required|accepted',
        ]);

        // Приводим время к H:i (страховка от "17:00:00" / "17:00 ")
        $bookingTime = substr(trim($validated['booking_time']), 0, 5);

        // Проверка, что услуга принадлежит этому автору
        $service = Service::where('id', $validated['service_id'])
            ->where('user_id', $author->id)
            ->firstOrFail();

        // Проверка занятости слота
        $exists = Booking::where('author_id', $author->id)
            ->whereDate('booking_date', $validated['booking_date'])
            ->where('booking_time', $bookingTime)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($exists) {
            return $this->failBack($request, $author, [
                'booking_time' => 'Этот слот уже занят. Выберите другое время.',
            ]);
        }

        $prepayment = round($service->price * 0.25, 2);
        $remaining  = $service->price - $prepayment;

        DB::beginTransaction();
        try {
            $booking = Booking::create([
                'booking_number' => 'CF-' . now()->format('dmy') . '-' . strtoupper(substr(uniqid(), -4)),
                'client_id'      => Auth::id(),
                'author_id'      => $author->id,
                'service_id'     => $service->id,
                'booking_date'   => $validated['booking_date'],
                'booking_time'   => $bookingTime,
                'status'         => 'pending',
                'brief'          => $validated['brief'] ?? null,
                'location'       => $validated['location'] ?? null,
                'total_price'    => $service->price,
                'prepayment'     => $prepayment,
                'remaining'      => $remaining,
                'payment_method' => $validated['payment_method'] ?? 'card',
                'terms_accepted' => true,
            ]);

            DB::commit();

            //  Успех → страница успеха
            return redirect()->route('bookings.success', $booking->id)
                ->with('success', 'Бронирование оформлено!');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->failBack($request, $author, [
                'error' => 'Ошибка при создании брони: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Возврат на шаг 4 с сохранением данных 
     */
    private function failBack(Request $request, User $author, array $errors)
    {
        return redirect()
            ->route('bookings.create', $author)
            ->withInput($request->all())
            ->with('errors', $errors)
            ->with('step', 4); 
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