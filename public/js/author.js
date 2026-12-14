/**
 * Author Studio — интерактив
 */

document.addEventListener('DOMContentLoaded', function () {
    initUploadZone();
    initMiniCalendar();
});

/* ===== Drag & Drop загрузка ===== */
function initUploadZone() {
    const zone = document.getElementById('uploadZone');
    const input = document.getElementById('fileInput');
    if (!zone || !input) return;

    ['dragenter', 'dragover'].forEach(ev => {
        zone.addEventListener(ev, e => {
            e.preventDefault();
            zone.classList.add('dragover');
        });
    });

    ['dragleave', 'drop'].forEach(ev => {
        zone.addEventListener(ev, e => {
            e.preventDefault();
            zone.classList.remove('dragover');
        });
    });

    zone.addEventListener('drop', e => {
        const files = e.dataTransfer.files;
        if (files.length > 0) uploadFiles(files);
    });

    input.addEventListener('change', e => {
        if (e.target.files.length > 0) uploadFiles(e.target.files);
    });
}

function uploadFiles(files) {
    const formData = new FormData();
    Array.from(files).forEach(f => formData.append('files[]', f));

    const token = document.querySelector('meta[name="csrf-token"]').content;

    fetch('{{ route("author.portfolio.upload") }}'.replace('{{ route("author.portfolio.upload") }}', '/author-studio/portfolio/upload'), {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token },
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(err => alert('Ошибка загрузки: ' + err));
}

/* ===== Мини-календарь ===== */
function initMiniCalendar() {
    const grid = document.getElementById('miniCalendar');
    if (!grid) return;

    const now = new Date();
    const year = now.getFullYear();
    const month = now.getMonth();
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const startOffset = (firstDay.getDay() + 6) % 7;

    let html = ['Пн','Вт','Ср','Чт','Пт','Сб','Вс']
        .map(d => `<div class="calendar-day-header">${d}</div>`).join('');

    for (let i = 0; i < startOffset; i++) html += '<div></div>';

    for (let d = 1; d <= lastDay.getDate(); d++) {
        const date = new Date(year, month, d);
        const weekday = (date.getDay() + 6) % 7;
        const isPast = date < new Date(new Date().setHours(0,0,0,0));
        const isFree = !isPast && weekday < 5 && [18,20,23,25,26,29].includes(d);

        let cls = 'calendar-day';
        if (isPast) cls += ' busy';
        else if (isFree) cls += ' free';
        else cls += ' busy';

        html += `<div class="${cls}">${d}</div>`;
    }

    grid.innerHTML = html;
}