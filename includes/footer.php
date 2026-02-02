    <footer class="site-footer" style="background-color: var(--color-text-main); color: var(--color-bg); padding: 4rem 0;">
        <div class="container">
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 2rem;">
                <div class="footer-col">
                    <h3 style="color: var(--color-bg);">OPTIKA.</h3>
                    <p>Премиальная оптика в г. Майкоп.<br>Забота о вашем зрении и стиле.</p>
                </div>
                <div class="footer-col">
                    <h4>Навигация</h4>
                    <ul style="opacity: 0.8;">
                        <li><a href="about.php">О салоне</a></li>
                        <li><a href="services.php">Услуги</a></li>
                        <li><a href="products.php">Каталог</a></li>
                    </ul>
                </div>
                <div class="footer-col" id="contact">
                    <h4>Контакты</h4>
                    <p>г. Майкоп, ул. Ленина, 123</p>
                    <p>+7 (999) 000-00-00</p>
                    <p>Daily: 10:00 - 20:00</p>
                </div>
            </div>
            <div style="margin-top: 3rem; pt: 2rem; border-top: 1px solid rgba(255,255,255,0.1); text-align: center; opacity: 0.5; font-size: 0.8rem;">
                &copy; <?php echo date('Y'); ?> OPTIKA. All rights reserved. <span style="font-size: 0.6rem; opacity: 0.3;">v<?php echo time(); ?></span>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <!-- GSAP Core -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Main JS -->
    <script src="assets/js/main.js?v=<?php echo time(); ?>"></script>
</body>
</html>
