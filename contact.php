<?php 
session_start();
$light_header_text = true;
include 'includes/header.php'; 
?>

<main>
    <!-- CONTACT HERO -->
    <section class="contact-hero">
        <div class="contact-hero-overlay"></div>
        <div class="container reveal" style="position: relative; z-index: 2; text-align: center;">
            <h1 class="contact-title">Контакты</h1>
            <div class="contact-divider"></div>
            <p class="contact-subtitle">
                Мы всегда рады видеть вас. <br>
                Запишитесь на прием или просто заходите в гости.
            </p>
        </div>
    </section>

    <!-- INFO GRID -->
    <section class="contact-info bg-white" style="padding: 4rem 0;">
        <div class="container">
            <div class="info-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                
                <!-- Address Card -->
                <div class="info-card reveal" style="padding: 2rem; border: 1px solid rgba(0,0,0,0.05); border-radius: 8px; transition: transform 0.3s ease;">
                    <div class="icon" style="color: var(--color-accent); margin-bottom: 1rem;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    </div>
                    <h3 style="margin-bottom: 0.5rem;">Наш адрес</h3>
                    <p style="opacity: 0.8; margin-bottom: 1rem;">г. Майкоп, ул. Ленина, 123</p>
                    <a href="#" style="color: var(--color-text-main); text-decoration: underline; font-size: 0.9rem;">Построить маршрут &rarr;</a>
                </div>

                <!-- Phone Card -->
                <div class="info-card reveal" style="padding: 2rem; border: 1px solid rgba(0,0,0,0.05); border-radius: 8px; transition: transform 0.3s ease; transition-delay: 0.1s;">
                    <div class="icon" style="color: var(--color-accent); margin-bottom: 1rem;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    </div>
                    <h3 style="margin-bottom: 0.5rem;">Телефон</h3>
                    <p style="opacity: 0.8; margin-bottom: 1rem;">+7 (999) 000-00-00</p>
                    <a href="tel:+79990000000" style="color: var(--color-text-main); text-decoration: underline; font-size: 0.9rem;">Позвонить</a>
                </div>

                <!-- Hours Card -->
                <div class="info-card reveal" style="padding: 2rem; border: 1px solid rgba(0,0,0,0.05); border-radius: 8px; transition: transform 0.3s ease; transition-delay: 0.2s;">
                    <div class="icon" style="color: var(--color-accent); margin-bottom: 1rem;">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    </div>
                    <h3 style="margin-bottom: 0.5rem;">Режим работы</h3>
                    <p style="opacity: 0.8; margin-bottom: 0.5rem;">Ежедневно: 10:00 - 20:00</p>
                    <span id="status-badge" style="display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 0.8rem; background: #e6f4ea; color: #1e8e3e;">Открыто сейчас</span>
                </div>

            </div>
        </div>
    </section>

    <!-- MAP & FORM SECTION -->
    <section class="map-form-section" style="display: grid; grid-template-columns: 1fr 1fr; min-height: 600px;">
        
        <!-- Map Side -->
        <div class="map-wrapper" style="background: #f0f0f0; min-height: 400px;">
            <!-- Simple filter for grayscale map effect -->
            <iframe 
                src="https://yandex.ru/map-widget/v1/?ll=40.100982%2C44.608776&z=16" 
                width="100%" 
                height="100%" 
                frameborder="0" 
                allowfullscreen="true" 
                style="filter: grayscale(100%) invert(5%) sepia(20%); display: block;"
            ></iframe>
        </div>

        <!-- Form Side -->
        <div id="feedback-form" class="form-wrapper bg-dark" style="padding: 4rem; display: flex; flex-direction: column; justify-content: center; color: var(--color-bg);">
            <h2 class="reveal" style="font-size: 2.5rem; margin-bottom: 2rem; color: var(--color-bg);">Напишите <span class="text-accent" style="font-style: italic;">нам</span></h2>
            
            <form class="contact-form reveal" style="display: flex; flex-direction: column; gap: 1.5rem; max-width: 400px;" action="send_mail.php" method="POST">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Ваше Имя" autocomplete="name" required>
                </div>
                <div class="form-group">
                    <input type="tel" name="phone" placeholder="Телефон" autocomplete="tel" required>
                </div>
                <div class="form-group">
                    <textarea name="message" placeholder="Сообщение или удобное время" rows="1"></textarea>
                </div>

                <div class="form-group checkbox-group" style="display: flex; gap: 0.5rem; align-items: center; font-size: 0.8rem; color: rgba(255,255,255,0.8);">
                    <input type="checkbox" id="consent" required style="margin-top: 0; cursor: pointer;">
                    <label for="consent" style="cursor: pointer; line-height: 1.3;">
                        Я даю согласие на обработку персональных данных
                    </label>
                </div>
                
                <button type="submit" class="btn" style="align-self: flex-start; margin-top: 0.5rem; background: var(--color-accent); color: white; border: none;">Отправить</button>
            </form>
        </div>

    </section>

</main>

<?php include 'includes/footer.php'; ?>

<!-- SUCCESS MODAL -->
<div id='success-modal' class='modal-overlay <?php echo isset($_SESSION['success']) ? 'active' : ''; ?>'>
    <div class='modal-box'>
        <div class='modal-icon'>
            <svg viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='M22 11.08V12a10 10 0 1 1-5.93-9.14'></path><polyline points='22 4 12 14.01 9 11.01'></polyline></svg>
        </div>
        <h3>Заявка отправлена!</h3>
        <p>Мы свяжемся с вами в ближайшее время.</p>
        <button class='modal-close-btn' onclick='document.getElementById("success-modal").classList.remove("active")'>Отлично</button>
    </div>
</div>
<?php unset($_SESSION['success']); ?>