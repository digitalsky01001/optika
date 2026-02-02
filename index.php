<?php include 'includes/header.php'; ?>

<main>
    <!-- HERO SECTION -->
    <!-- HERO SECTION -->
    <section class="hero" style="height: 100vh; min-height: 700px; display: flex; align-items: center; position: relative; padding-top: 80px; overflow: hidden; background-color: var(--color-bg);">
        <div class="container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; height: 100%; align-items: center;">
            
            <div class="hero-content" style="display: flex; flex-direction: column; justify-content: center; height: 100%; z-index: 10;">
                <h1 style="font-size: 4rem; line-height: 1.1; margin-bottom: 2rem;">
                    Искусство <br>
                    <span class="text-accent" style="font-style: italic;">видеть</span> мир.
                </h1>
                <p style="font-size: 1.2rem; margin-bottom: 2.5rem; opacity: 0.8; max-width: 500px;">
                    Премиальная оптика, эксклюзивные оправы и профессиональная диагностика зрения в центре Майкопа.
                </p>
                <div class="hero-btns">
                    <a href="products.php" class="btn">Коллекция 2025</a>
                </div>
            </div>

            <div class="hero-visual" id="home-hero-container" style="width: 100%; height: 100%; min-height: 400px; position: relative; display: flex; align-items: center; justify-content: center; z-index: 5;">
                <canvas id="hero-canvas" style="width: 100%; height: 100%; object-fit: contain;"></canvas>
            </div>
            
        </div>
    </section>
            
        </div>
    </section>

    <!-- ABOUT TEASER (PREMIUM REDESIGN) -->
    <section class="about-premium" style="padding: 5rem 0;">
        <div class="container" style="position: relative;">
            <div class="about-layout" style="display: flex; align-items: center; justify-content: center; gap: 4rem;">
                
                <!-- Image Side -->
                <div class="about-visual" style="position: relative; flex: 1; max-width: 500px;">
                    <div class="image-wrapper" style="position: relative; overflow: hidden; border-radius: 4px;">
                        <img src="assets/img/about_model.png" alt="Стиль и оптика" style="width: 100%; display: block; filter: sepia(0.2);">
                    </div>
                    <!-- Decorative Element -->
                    <div style="position: absolute; top: -20px; left: -20px; width: 100px; height: 100px; border-top: 2px solid var(--color-accent); border-left: 2px solid var(--color-accent); z-index: -1;"></div>
                </div>

                <!-- Text Side -->
                <div class="about-content" style="position: relative; flex: 1; max-width: 600px; padding: 3rem; background: rgba(255,255,255,0.8); backdrop-filter: blur(10px); border-left: 5px solid var(--color-accent); box-shadow: 0 20px 50px rgba(0,0,0,0.05); transform: translateX(-50px);">
                    <h5 style="color: var(--color-accent); text-transform: uppercase; letter-spacing: 0.2em; margin-bottom: 1rem; font-size: 0.8rem;">Философия</h5>
                    <h2 style="font-size: 3rem; margin-bottom: 2rem; line-height: 1.2;">Оптика как <br> <span style="font-style: italic;">искусство</span></h2>
                    <p style="font-size: 1.1rem; opacity: 0.8; line-height: 1.8; margin-bottom: 2rem;">
                        Мы верим, что очки — это не просто медицинская необходимость, а главный аксессуар вашего гардероба. 
                        В нашем пространстве мы объединили высокую моду и передовые технологии диагностики.
                    </p>
                    <a href="about.php" class="btn-link" style="font-family: var(--font-display); font-style: italic; font-size: 1.2rem; border-bottom: 1px solid currentColor;">Узнать больше о нас</a>
                    
                    <!-- Decorative Element (Bottom Right) -->
                    <div style="position: absolute; bottom: -20px; right: -20px; width: 100px; height: 100px; border-bottom: 2px solid var(--color-accent); border-right: 2px solid var(--color-accent); z-index: -1;"></div>
                </div>

            </div>
        </div>
    </section>

    <!-- POPULAR CATEGORIES -->
    <section class="categories-section" style="padding: 5rem 0;">
        <div class="container">
            <div class="section-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem;">
                <h2 style="font-size: 3rem; margin: 0;">Коллекции</h2>
                <a href="products.php" class="btn-link" style="border-bottom: 1px solid currentColor; padding-bottom: 2px;">Смотреть все</a>
            </div>
            
            <div class="categories-grid">
                <!-- Card 1 -->
                <a href="products.php?category=sunglasses" class="category-card">
                    <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=800&auto=format&fit=crop" alt="Солнцезащитные очки">
                    <div class="category-content">
                        <h3 class="category-title">Солнцезащитные</h3>
                        <span class="category-link">Подробнее &rarr;</span>
                    </div>
                </a>
                <!-- Card 2 -->
                <a href="products.php?category=frames" class="category-card">
                    <img src="https://images.unsplash.com/photo-1577803645773-f96470509666?q=80&w=800&auto=format&fit=crop" alt="Оправы">
                    <div class="category-content">
                        <h3 class="category-title">Оправы</h3>
                        <span class="category-link">Подробнее &rarr;</span>
                    </div>
                </a>
                <!-- Card 3 -->
                <a href="products.php?category=lenses" class="category-card">
                    <img src="assets/img/contact_lenses.png" alt="Линзы">
                    <div class="category-content">
                        <h3 class="category-title">Контактные линзы</h3>
                        <span class="category-link">Подробнее &rarr;</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- SERVICES OVERVIEW -->
    <section class="services-section bg-light">
        <div class="container">
            <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Наши Услуги</h2>
            <p style="margin-bottom: 3rem; opacity: 0.7;">Полный спектр офтальмологических услуг для вашего зрения</p>
            
            <div class="service-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <!-- Eye Icon (Diagnostics) -->
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                            <circle cx="12" cy="12" r="3"/>
                            <path d="M12 15a3 3 0 0 1-3-3"/>
                        </svg>
                    </div>
                    <h3>Диагностика</h3>
                    <p style="font-size: 0.9rem; opacity: 0.7; margin-top: 0.5rem;">Проверка зрения на высокоточном оборудовании</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <!-- Tools Icon (Repair) -->
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                        </svg>
                    </div>
                    <h3>Мастерская</h3>
                    <p style="font-size: 0.9rem; opacity: 0.7; margin-top: 0.5rem;">Ремонт, чистка и замена деталей за 30 минут</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <!-- Glasses Icon (Selection) -->
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="6" cy="15" r="4"/>
                            <circle cx="18" cy="15" r="4"/>
                            <path d="M14 15a2 2 0 0 0-2-2 2 2 0 0 0-2 2"/>
                            <path d="M2.5 13L5 7c.7-1.3 1.4-2 3-2"/>
                            <path d="M21.5 13L19 7c-.7-1.3-1.4-2-3-2"/>
                        </svg>
                    </div>
                    <h3>Стилист</h3>
                    <p style="font-size: 0.9rem; opacity: 0.7; margin-top: 0.5rem;">Подбор оправы с учетом анатомии лица</p>
                </div>
            </div>
        </div>
    </section>

    <!-- NEW ARRIVALS SLIDER (Refined) -->
    <section class="new-arrivals bg-dark" style="padding: 6rem 0; overflow: hidden;">
        <div class="container" style="position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 4rem;">
                <h2 style="font-size: 3rem; margin: 0; color: var(--color-bg);">Новинки <span  class="text-accent" style="font-family: var(--font-main); font-weight: 300; font-size: 2.5rem;">сезона</span></h2>
                
                <!-- Custom Navigation Buttons -->
                <div class="slider-nav" style="display: flex; gap: 1rem;">
                    <div class="swiper-button-prev-custom btn-nav">&larr;</div>
                    <div class="swiper-button-next-custom btn-nav">&rarr;</div>
                </div>
            </div>
            
            <!-- Swiper -->
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide product-slide">
                        <div class="slide-img">
                            <img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?q=80&w=600" alt="Ray-Ban Aviator">
                        </div>
                        <h4 class="slide-title">Ray-Ban Aviator</h4>
                        <span class="slide-link">Подробнее</span>
                    </div>
                    <!-- Slide 2 -->
                    <div class="swiper-slide product-slide">
                        <div class="slide-img">
                            <img src="https://images.unsplash.com/photo-1508296695146-25e9436d08da?q=80&w=600" alt="Gucci Round">
                        </div>
                        <h4 class="slide-title">Gucci Round</h4>
                        <span class="slide-link">Подробнее</span>
                    </div>
                    <!-- Slide 3 -->
                    <div class="swiper-slide product-slide">
                        <div class="slide-img">
                            <img src="https://images.unsplash.com/photo-1509695507497-903c140c43b0?q=80&w=600" alt="Tom Ford Square">
                        </div>
                        <h4 class="slide-title">Tom Ford Square</h4>
                        <span class="slide-link">Подробнее</span>
                    </div>
                    <!-- Slide 4 -->
                    <div class="swiper-slide product-slide">
                        <div class="slide-img">
                            <img src="https://images.unsplash.com/photo-1483412919093-03a22057d0d7?q=80&w=600" alt="Prada Cat Eye">
                        </div>
                        <h4 class="slide-title">Prada Cat Eye</h4>
                        <span class="slide-link">Подробнее</span>
                    </div>
                    <!-- Slide 5 -->
                    <div class="swiper-slide product-slide">
                            <div class="slide-img">
                            <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=600" alt="Vogue Classic">
                        </div>
                        <h4 class="slide-title">Vogue Classic</h4>
                        <span class="slide-link">Подробнее</span>
                    </div>
                    <!-- Slide 6 -->
                    <div class="swiper-slide product-slide">
                        <div class="slide-img">
                            <img src="https://images.unsplash.com/photo-1577803645773-f96470509666?q=80&w=600" alt="Saint Laurent Bold">
                        </div>
                        <h4 class="slide-title">Saint Laurent Bold</h4>
                        <span class="slide-link">Подробнее</span>
                    </div>
                    <!-- Slide 7 -->
                    <div class="swiper-slide product-slide">
                        <div class="slide-img">
                            <img src="https://images.unsplash.com/photo-1563903530908-afdd155d057a?q=80&w=600" alt="Dior Oversized">
                        </div>
                        <h4 class="slide-title">Dior Oversized</h4>
                        <span class="slide-link">Подробнее</span>
                    </div>
                    <!-- Slide 8 -->
                    <div class="swiper-slide product-slide">
                        <div class="slide-img">
                            <img src="https://images.unsplash.com/photo-1614715838608-dd527c2a1181?q=80&w=600" alt="Oliver Peoples Vintage">
                        </div>
                        <h4 class="slide-title">Oliver Peoples Vintage</h4>
                        <span class="slide-link">Подробнее</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ADVANTAGES (Asymmetrical Grid) -->
    <section class="advantages bg-dark" style="padding: 3rem 0 6rem 0;">
        <div class="container">
            <h2 style="color: var(--color-bg); font-size: 3rem; margin-bottom: 4rem; text-align: left;">Наши <br><span class="text-accent" style="font-style: italic;">преимущества</span></h2>
            
            <div class="advantages-grid">
                <!-- Main Feature (Large) -->
                <div class="adv-card adv-large">
                    <img src="assets/img/optical_equipment_dark.png" alt="Оборудование" class="adv-bg-img">
                    <div class="adv-content">
                        <span class="adv-number">01</span>
                        <h3>Точность</h3>
                        <p>Используем новейшие японские рефрактометры для диагностики зрения с точностью до 0.01 диоптрии.</p>
                    </div>
                </div>

                <!-- Secondary Features (Stacked) -->
                <div class="adv-stack">
                    <div class="adv-card adv-small">
                        <div class="adv-content">
                            <span class="adv-number">02</span>
                            <h3>Гарантия 2 года</h3>
                            <p>Мы уверены в качестве. Полная гарантия на все виды покрытий линз и соединения оправ.</p>
                        </div>
                    </div>
                    
                    <div class="adv-card adv-small" style="background: var(--color-accent); color: var(--color-text-main);">
                        <div class="adv-content">
                            <span class="adv-number" style="color: rgba(62,39,35,0.4);">03</span>
                            <h3>Персональный стиль</h3>
                            <p style="opacity: 0.9;">Наши стилисты обучаются в Италии и подберут оправу, идеально подходящую вашему типу лица.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BRANDS TICKER -->
    <section class="brands-ticker" style="padding: 4rem 0; overflow: hidden; background: #fafafa;">
        <div class="container" style="margin-bottom: 2rem;">
            <p style="text-align: center; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.2em; opacity: 0.5;">Официальные партнеры</p>
        </div>
        
        <div class="marquee-wrapper">
            <div class="marquee-track">
                <!-- Group 1 -->
                <div class="marquee-group">
                    <span class="brand-item">Ray-Ban</span>
                    <span class="brand-item">Vogue</span>
                    <span class="brand-item">Dolce & Gabbana</span>
                    <span class="brand-item">Giorgio Armani</span>
                    <span class="brand-item">Prada</span>
                    <span class="brand-item">Versace</span>
                    <span class="brand-item">Tom Ford</span>
                    <span class="brand-item">Gucci</span>
                    <span class="brand-item">Saint Laurent</span>
                </div>
                <!-- Group 2 (Duplicate for loop) -->
                <div class="marquee-group" aria-hidden="true">
                    <span class="brand-item">Ray-Ban</span>
                    <span class="brand-item">Vogue</span>
                    <span class="brand-item">Dolce & Gabbana</span>
                    <span class="brand-item">Giorgio Armani</span>
                    <span class="brand-item">Prada</span>
                    <span class="brand-item">Versace</span>
                    <span class="brand-item">Tom Ford</span>
                    <span class="brand-item">Gucci</span>
                    <span class="brand-item">Saint Laurent</span>
                </div>
            </div>
        </div>
    </section>
    
</main>

<?php include 'includes/footer.php'; ?>
