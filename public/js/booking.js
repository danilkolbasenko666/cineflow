/**
 * CineFlow — Логика бронирования
 */

let currentStep = BOOKING_DATA.currentStep || 1;
let selectedService = null;
let selectedDate = null;
let selectedTime = null;
let calendarDate = new Date();
calendarDate.setDate(1);

document.addEventListener('DOMContentLoaded', function () {
    if (BOOKING_DATA.selectedServiceId) {
        const service = BOOKING_DATA.services.find(s => s.id === BOOKING_DATA.selectedServiceId);
        if (service) selectService(service.id);
    }

    renderCalendar();
    updateSidebar();
});

/* ===== ПЕРЕКЛЮЧЕНИЕ ШАГОВ ===== */
function showStep(step) {
    document.querySelectorAll('.booking-step').forEach(el => el.classList.remove('active'));
    const target = document.querySelector(`.booking-step[data-step="${step}"]`);
    if (target) target.classList.add('active');

    document.querySelectorAll('.stepper-step').forEach(el => {
        const s = parseInt(el.dataset.step);
        el.classList.toggle('active', s <= step);
        const icon = el.querySelector('.step-icon');
        if (s < step) icon.textContent = '✓';
        else icon.textContent = String(s).padStart(2, '0');
    });

    currentStep = step;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function nextStep(step) {
    if (currentStep === 1 && !selectedService) {
        alert('Выбери услугу');
        return;
    }
    if (currentStep === 2 && (!selectedDate || !selectedTime)) {
        alert('Выбери дату и время');
        return;
    }
    if (currentStep === 3) updateSummary();
    showStep(step);
}

function prevStep(step) {
    showStep(step);
}

/* ===== ВЫБОР УСЛУГИ ===== */
function selectService(id) {
    selectedService = BOOKING_DATA.services.find(s => s.id === id);
    if (!selectedService) return;

    document.querySelectorAll('.service-option').forEach(el => el.classList.remove('selected'));
    const radio = document.querySelector(`input[name="service_id"][value="${id}"]`);
    if (radio) {
        radio.checked = true;
        radio.closest('.service-option').classList.add('selected');
    }

    updateSidebar();
}

/* ===== КАЛЕНДАРЬ ===== */
function renderCalendar() {
    const grid = document.getElementById('calendarGrid');
    if (!grid) return;

    const monthNames = ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
                        'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'];
    const dayNames = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];

    document.getElementById('calendarMonth').textContent =
        `${monthNames[calendarDate.getMonth()]} ${calendarDate.getFullYear()}`;

    let html = dayNames.map(d => `<div class="calendar-day-header">${d}</div>`).join('');

    const year = calendarDate.getFullYear();
    const month = calendarDate.getMonth();
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const startOffset = (firstDay.getDay() + 6) % 7;

    for (let i = 0; i < startOffset; i++) html += '<div></div>';

    // Сегодня без времени
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    for (let d = 1; d <= lastDay.getDate(); d++) {
        const date = new Date(year, month, d);
        date.setHours(0, 0, 0, 0);
        const dateStr = date.toISOString().split('T')[0];
        const weekday = (date.getDay() + 6) % 7; // 0=Пн ... 5=Сб 6=Вс

        const isPast = date < today;
        const isSelected = selectedDate === dateStr;
        // Свободны будущие будни (не выходные). Прошедшие и выходные — заняты.
        const isFree = !isPast && weekday < 5;

        let cls = 'calendar-day';
        if (isPast) cls += ' disabled';
        else if (isSelected) cls += ' selected';
        else if (isFree) cls += ' free';
        else cls += ' busy';

        // onclick только для не-disabled
        const clickable = !isPast;
        html += `<div class="${cls}" ${clickable ? `onclick="selectDate('${dateStr}', ${d})"` : ''}>${d}</div>`;
    }

    grid.innerHTML = html;
}

function changeMonth(delta) {
    calendarDate.setMonth(calendarDate.getMonth() + delta);
    renderCalendar();
}

function selectDate(dateStr, day) {
    selectedDate = dateStr;
    document.getElementById('bookingDate').value = dateStr;
    renderCalendar();
    loadTimeSlots(dateStr);
}

/* ===== СЛОТЫ ВРЕМЕНИ ===== */
async function loadTimeSlots(date) {
    const container = document.getElementById('timeSlots');
    const label = document.getElementById('selectedDateLabel');
    const serviceId = selectedService ? selectedService.id : '';

    label.textContent = `${new Date(date).toLocaleDateString('ru-RU', {day:'numeric', month:'long'})} · ${selectedService?.duration || 3} часа`;
    container.innerHTML = '<div class="text-muted-cine small">Загрузка...</div>';

    try {
        const url = `${BOOKING_DATA.availabilityUrl}?date=${date}&service_id=${serviceId}`;
        const res = await fetch(url);
        const data = await res.json();

        if (!data.slots || data.slots.length === 0) {
            container.innerHTML = '<div class="text-muted-cine small">Нет свободных слотов</div>';
            return;
        }

        container.innerHTML = data.slots.map(t =>
            `<div class="time-slot ${selectedTime === t ? 'selected' : ''}" onclick="selectTime('${t}')">${t}</div>`
        ).join('');
    } catch (e) {
        container.innerHTML = '<div class="text-danger small">Ошибка загрузки слотов</div>';
    }
}

function selectTime(time) {
    selectedTime = time;
    document.getElementById('bookingTime').value = time;
    document.querySelectorAll('.time-slot').forEach(el => el.classList.remove('selected'));
    event.target.classList.add('selected');
    updateSidebar();
}

/* ===== ОБНОВЛЕНИЕ САЙДБАРА ===== */
function updateSidebar() {
    if (selectedService) {
        document.getElementById('sidebarServiceTitle').textContent = selectedService.title;
        document.getElementById('sidebarServiceDesc').textContent = selectedService.description;
        document.getElementById('sidebarTotal').textContent =
            new Intl.NumberFormat('ru-RU').format(selectedService.price) + ' ₽';
        document.getElementById('sidebarPrepayment').textContent =
            new Intl.NumberFormat('ru-RU').format(selectedService.price * 0.25) + ' ₽';
        document.getElementById('sidebarRemaining').textContent =
            new Intl.NumberFormat('ru-RU').format(selectedService.price * 0.75) + ' ₽';
        document.getElementById('payAmount').textContent =
            new Intl.NumberFormat('ru-RU').format(selectedService.price * 0.25);
        document.getElementById('serviceTitleDisplay').value = selectedService.title;
    }

    if (selectedDate) {
        const d = new Date(selectedDate);
        document.getElementById('sidebarDate').textContent =
            d.toLocaleDateString('ru-RU', {day:'numeric', month:'long', year:'numeric'});
    }
    if (selectedTime) {
        document.getElementById('sidebarTime').textContent = selectedTime;
    }
}

function updateSummary() {
    if (selectedService) document.getElementById('summaryTitle').textContent = selectedService.title;
    if (selectedDate) {
        const d = new Date(selectedDate);
        document.getElementById('summaryDate').textContent =
            d.toLocaleDateString('ru-RU', {day:'numeric', month:'long', year:'numeric'});
    }
    if (selectedTime) document.getElementById('summaryTime').textContent = selectedTime;

    const loc = document.querySelector('input[name="location"]')?.value;
    document.getElementById('summaryLocation').textContent = loc || '—';
}