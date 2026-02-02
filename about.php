<?php 
$light_header_text = true;
include 'includes/header.php'; 
?>

<main>
    <!-- Hero Section -->
    <section class="about-hero">
        <div class="about-hero-bg">
            <!-- More relevant optics image: Glasses display -->
            <img src="https://images.unsplash.com/photo-1574258495973-f010dfbb5371?q=80&w=1920&auto=format&fit=crop" alt="Optika Salon Glasses Display">
        </div>
        <div class="container reveal">
            <h1>О Салоне</h1>
            <p class="about-lead">Более 10 лет мы заботимся о вашем зрении, объединяя медицинскую точность с высокой модой. Мы верим, что очки — это не просто необходимость, а способ самовыражения.</p>
        </div>
    </section>

    <!-- Story Section -->
    <section class="story-section">
        <div class="container">
            <div class="story-grid">
                <div class="story-image reveal">
                    <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?q=80&w=800&auto=format&fit=crop" alt="Интерьер бутика">
                </div>
                <div class="story-content reveal">
                    <h2>Наша Философия</h2>
                    <p>Мы создали пространство, где подбор очков напоминает посещение бутика, а не больницы. Мы верим, что правильно подобранная оправа способна изменить не только внешность, но и самоощущение.</p>
                    <p>В нашем арсенале — передовое оборудование для диагностики, которое позволяет выявлять малейшие отклонения, и коллекция оправ, отобранная вручную на выставках в Милане и Париже.</p>
                    <div style="margin-top: 2rem; font-family: var(--font-display); font-size: 1.5rem; color: var(--color-accent);">Optika Team</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <h2 class="reveal" style="text-align: center; margin-bottom: 3rem;">Наши Ценности</h2>
            <div class="values-grid">
                <div class="value-card reveal">
                    <span class="value-icon">✦</span> <!-- Simple unicode icon for now due to no icon lib -->
                    <h3>Эстетика</h3>
                    <p>Каждая оправа в нашем салоне — это произведение искусства, призванное подчеркнуть вашу индивидуальность.</p>
                </div>
                <div class="value-card reveal" style="transition-delay: 0.1s;">
                    <span class="value-icon">✚</span>
                    <h3>Забота</h3>
                    <p>Медицинский подход к каждому клиенту. Мы не просто продаем очки, мы сохраняем ваше здоровье.</p>
                </div>
                <div class="value-card reveal" style="transition-delay: 0.2s;">
                    <span class="value-icon">★</span>
                    <h3>Качество</h3>
                    <p>Только сертифицированные линзы и оправы от ведущих мировых производителей. Никаких компромиссов.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <h2 class="reveal" style="margin-bottom: 1rem;">Наши Специалисты</h2>
            <p class="reveal" style="max-width: 600px; margin: 0 auto; opacity: 0.7;">Профессионалы, которые помогут вам увидеть мир по-новому</p>
            
            <div class="team-grid">
                <div class="team-card reveal">
                    <div class="team-img-wrapper">
                         <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Анна Петрова">
                    </div>
                    <h4>Анна Петрова</h4>
                    <p class="team-role">Главный оптометрист</p>
                </div>
                <div class="team-card reveal" style="transition-delay: 0.1s;">
                    <div class="team-img-wrapper">
                         <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Игорь Смирнов">
                    </div>
                    <h4>Игорь Смирнов</h4>
                    <p class="team-role">Стилист-консультант</p>
                </div>
                <div class="team-card reveal" style="transition-delay: 0.2s;">
                    <div class="team-img-wrapper">
                         <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Елена Волкова">
                    </div>
                    <h4>Елена Волкова</h4>
                    <p class="team-role">Мастер-оптик</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
