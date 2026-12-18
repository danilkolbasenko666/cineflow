{{-- ===== ПОДВАЛ ===== --}}
<footer class="cine-footer">
    <div class="container">

        {{-- Верхняя строка --}}
        <div class="cine-footer-top">
            <a href="{{ route('home') }}" class="cine-footer-logo text-decoration-none">
                CineFlow <span class="text-amber">•</span>
            </a>

            <span class="cine-footer-tagline">Moments in motion</span>

            <div class="cine-footer-links">
                <a href="#">Авторам</a>
                <a href="#">Поддержка</a>
                <a href="#">Telegram</a>
            </div>
        </div>

        {{-- Нижняя строка --}}
        <div class="cine-footer-bottom">
            <span>© {{ date('Y') }} CineFlow · Концепт платформы</span>
            <div class="cine-footer-legal">
                <a href="#">Конфиденциальность</a>
                <a href="#">Условия сервиса</a>
            </div>
        </div>

    </div>
</footer>