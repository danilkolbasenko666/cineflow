@extends('layouts.booking')

@section('title', 'Бронирование — ' . $author->name)

@section('content')

<div class="container py-4">
    {{-- Кнопка назад --}}
    <a href="{{ route('authors.show', $author) }}" class="booking-back-btn">
        <i class="bi bi-arrow-left"></i> К профилю
    </a>

    {{-- Stepper --}}
    <div class="booking-stepper">
        <div class="stepper-step {{ $step >= 1 ? 'active' : '' }}" data-step="1">
            <span class="step-icon">{{ $step > 1 ? '✓' : '01' }}</span>
            <span class="step-label">Услуга</span>
        </div>
        <div class="stepper-step {{ $step >= 2 ? 'active' : '' }}" data-step="2">
            <span class="step-icon">{{ $step > 2 ? '✓' : '02' }}</span>
            <span class="step-label">Дата и время</span>
        </div>
        <div class="stepper-step {{ $step >= 3 ? 'active' : '' }}" data-step="3">
            <span class="step-icon">{{ $step > 3 ? '✓' : '03' }}</span>
            <span class="step-label">Бриф</span>
        </div>
        <div class="stepper-step {{ $step >= 4 ? 'active' : '' }}" data-step="4">
            <span class="step-icon">04</span>
            <span class="step-label">Оплата</span>
        </div>
    </div>

    <div class="row g-4">
        {{-- Левая колонка: форма --}}
        <div class="col-lg-8">
            <form action="{{ route('bookings.store', $author) }}" method="POST" id="bookingForm">
                @csrf

                {{-- ШАГ 1: Услуга --}}
                <div class="booking-step {{ $step == 1 ? 'active' : '' }}" data-step="1">
                    <h1 class="booking-page-title">Выбери свой формат</h1>
                    <p class="booking-page-subtitle">Хороший кадр начинается с правильного выбора.</p>

                    @foreach($author->services as $service)
                        <label class="service-option {{ $selectedServiceId == $service->id ? 'selected' : '' }}">
                            <input type="radio" name="service_id" value="{{ $service->id }}"
                                   {{ $selectedServiceId == $service->id ? 'checked' : '' }}
                                   onchange="selectService({{ $service->id }})">
                            <div class="service-option-content">
                                <div class="service-option-info">
                                    <div class="service-option-title">{{ $service->title }}</div>
                                    <p class="service-option-desc">{{ $service->description }}</p>
                                </div>
                                <div class="service-option-price">{{ $service->formatted_price }}</div>
                            </div>
                        </label>
                    @endforeach

                    <div class="booking-actions">
                        <a href="{{ route('authors.show', $author) }}" class="btn-cancel">Отмена</a>
                        <button type="button" class="btn btn-amber" onclick="nextStep(2)">
                            Продолжить <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>

                {{-- ШАГ 2: Дата и время --}}
                <div class="booking-step {{ $step == 2 ? 'active' : '' }}" data-step="2">
                    <h1 class="booking-page-title">Когда создадим историю?</h1>
                    <p class="booking-page-subtitle">Янтарным отмечены свободные дни автора.</p>

                    <div class="row g-4">
                        <div class="col-md-7">
                            <div class="cine-card p-4" style="background:#fff;">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold mb-0" id="calendarMonth">Июнь 2026</h5>
                                    <div>
                                        <button type="button" class="btn btn-sm btn-link text-muted-cine" onclick="changeMonth(-1)">
                                            <i class="bi bi-chevron-left"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-link text-muted-cine" onclick="changeMonth(1)">
                                            <i class="bi bi-chevron-right"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="calendar-grid" id="calendarGrid"></div>
                                <div class="d-flex gap-3 mt-3 small text-muted-cine">
                                    <span><span class="calendar-dot free"></span> Свободно</span>
                                    <span><span class="calendar-dot busy"></span> Занято</span>
                                    <span><span class="calendar-dot booked"></span> Заказ</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="cine-card p-4" style="background:#fff;">
                                <h5 class="fw-bold mb-1">Время начала</h5>
                                <p class="text-muted-cine small mb-3" id="selectedDateLabel">Выбери дату слева</p>
                                <div id="timeSlots" class="d-flex flex-column gap-2">
                                    <div class="text-muted-cine small">Сначала выбери дату</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="booking_date" id="bookingDate">
                    <input type="hidden" name="booking_time" id="bookingTime">

                    <div class="booking-actions">
                        <button type="button" class="btn-cancel" onclick="prevStep(1)">
                            <i class="bi bi-arrow-left"></i> Назад
                        </button>
                        <button type="button" class="btn btn-amber" onclick="nextStep(3)">
                            Продолжить <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>

                {{-- ШАГ 3: Бриф --}}
                <div class="booking-step {{ $step == 3 ? 'active' : '' }}" data-step="3">
                    <h1 class="booking-page-title">Расскажи о своей идее</h1>
                    <p class="booking-page-subtitle">Немного контекста — и мы будем на одной волне.</p>

                    <div class="mb-4">
                        <label class="form-label text-muted-cine small">Что будем снимать?</label>
                        <input type="text" name="service_title_display" class="form-control" id="serviceTitleDisplay" readonly>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted-cine small">Твои пожелания</label>
                        <textarea name="brief" class="form-control" rows="4" placeholder="Опиши идею, настроение, референсы..."></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted-cine small">Локация</label>
                        <input type="text" name="location" class="form-control" placeholder="Москва, парк Коломенское">
                    </div>

                    <div class="booking-actions">
                        <button type="button" class="btn-cancel" onclick="prevStep(2)">
                            <i class="bi bi-arrow-left"></i> Назад
                        </button>
                        <button type="button" class="btn btn-amber" onclick="nextStep(4)">
                            Продолжить <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>

                {{-- ШАГ 4: Оплата --}}
                <div class="booking-step {{ $step == 4 ? 'active' : '' }}" data-step="4">
                    <h1 class="booking-page-title">Остался один кадр</h1>
                    <p class="booking-page-subtitle">Проверь детали. Мы бережно сохраним твой момент.</p>

                    <div class="cine-card p-4 mb-4" style="background:#fff;">
                        <h5 class="fw-bold mb-3" id="summaryTitle">—</h5>
                        <div class="d-flex justify-content-between text-muted-cine mb-2">
                            <span>Дата</span>
                            <span id="summaryDate">—</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted-cine mb-2">
                            <span>Время</span>
                            <span id="summaryTime">—</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted-cine">
                            <span>Локация</span>
                            <span id="summaryLocation">—</span>
                        </div>
                    </div>

                    <div class="cine-card p-4 mb-4" style="background:#fff;">
                        <h5 class="fw-bold mb-3">Банковская карта</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted-cine">МИР / Visa / Mastercard</span>
                            <i class="bi bi-check-circle-fill text-amber fs-4"></i>
                        </div>
                        <input type="hidden" name="payment_method" value="card">
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="terms_accepted" id="termsAccepted" required>
                        <label class="form-check-label text-muted-cine" for="termsAccepted">
                            Принимаю условия бронирования и политику отмены.
                        </label>
                    </div>

                    <div class="booking-actions">
                        <button type="button" class="btn-cancel" onclick="prevStep(3)">
                            <i class="bi bi-arrow-left"></i> Назад
                        </button>
                        <button type="submit" class="btn btn-amber" id="payButton">
                            Оплатить <span id="payAmount">0</span> ₽ <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Правая колонка: сайдбар --}}
        <div class="col-lg-4">
            <div class="booking-sidebar">
                <div class="booking-sidebar-author">
                    <img src="{{ asset('image/' . $author->avatar) }}" alt="{{ $author->name }}">
                    <div>
                        <div class="booking-sidebar-author-name">{{ $author->name }}</div>
                        <div class="booking-sidebar-author-rating">
                            <i class="bi bi-star-fill text-amber"></i> {{ number_format($author->reviews_avg_rating ?? 4.9, 1) }}
                            · Проверен CineFlow
                        </div>
                    </div>
                </div>

                <hr class="booking-sidebar-divider">

                <div class="booking-sidebar-service" id="sidebarServiceTitle">Выбери услугу</div>
                <div class="booking-sidebar-service-desc" id="sidebarServiceDesc">—</div>

                <hr class="booking-sidebar-divider">

                <div class="booking-sidebar-row">
                    <span class="booking-sidebar-label">Дата</span>
                    <span class="booking-sidebar-value" id="sidebarDate">Выбери на следующем шаге</span>
                </div>
                <div class="booking-sidebar-row">
                    <span class="booking-sidebar-label">Время</span>
                    <span class="booking-sidebar-value" id="sidebarTime">—</span>
                </div>

                <hr class="booking-sidebar-divider">

                <div class="booking-sidebar-row">
                    <span class="booking-sidebar-label">Стоимость</span>
                    <span class="booking-sidebar-total" id="sidebarTotal">—</span>
                </div>
                <div class="booking-sidebar-row">
                    <span class="booking-sidebar-label">Предоплата сейчас</span>
                    <span class="booking-sidebar-value" id="sidebarPrepayment">—</span>
                </div>
                <div class="booking-sidebar-row">
                    <span class="booking-sidebar-label">Остальное после съёмки</span>
                    <span class="booking-sidebar-value" id="sidebarRemaining">—</span>
                </div>

                <div class="booking-sidebar-footer">
                    Защищённая оплата · Возврат по условиям
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const BOOKING_DATA = {
        authorId: {{ $author->id }},
        services: @json($servicesData),
        availabilityUrl: @json($availabilityUrl),
        currentStep: {{ $step }},
        selectedServiceId: {{ $selectedServiceId ?? 'null' }},
    };
</script>
<script src="{{ asset('js/booking.js') }}"></script>
@endpush