<?php 
$light_header_text = true;
include 'includes/header.php'; 
?>

<main>
    <!-- Services Hero -->
    <section class="about-hero">
        <div class="about-hero-bg">
            <img src="https://images.unsplash.com/photo-1589753775412-4248492b512e?q=80&w=1920&auto=format&fit=crop" alt="">
        </div>
        <div class="container reveal">
            <h1>Наши Услуги</h1>
            <p class="about-lead">Мы объединяем медицинскую экспертизу с премиальным сервисом. Ваше зрение — в надежных руках наших специалистов.</p>
        </div>
    </section>

    <div class="container" style="padding: 4rem 1rem;">
        
        <!-- Service 1: Diagnostics -->
        <div class="service-row reveal">
            <div class="service-text">
                <h2>Диагностика Зрения</h2>
                <p>Полное обследование глаз на современном оборудовании. Мы не просто проверяем диоптрии, мы оцениваем здоровье ваших глаз, внутриглазное давление и состояние сетчатки.</p>
                <ul class="service-features">
                    <li>Компьютерная рефрактометрия</li>
                    <li>Биомикроскопия переднего отрезка глаза</li>
                    <li>Бесконтактная тонометрия</li>
                    <li>Консультация врача-офтальмолога</li>
                </ul>
                <div class="price-block">
                    <div class="price-label">
                        <span class="price-desc">Стоимость</span>
                        <span class="price-val">1 500 ₽</span>
                    </div>
                    <a href="contact.php#feedback-form" class="btn">Записаться</a>
                </div>
            </div>
            <div class="service-img-wrapper">
                <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?q=80&w=800&auto=format&fit=crop" alt="Диагностика зрения">
            </div>
        </div>

        <!-- Service 2: Style Selection -->
        <div class="service-row reveal">
            <div class="service-text">
                <h2>Подбор Очков</h2>
                <p>Наши стилисты помогут найти оправу, которая станет вашим идеальным аксессуаром. Мы учитываем форму лица, цветотип и ваш образ жизни.</p>
                <ul class="service-features">
                    <li>Индивидуальная консультация стилиста</li>
                    <li>Доступ к эксклюзивным коллекциям</li>
                    <li>Примерка с чашечкой кофе</li>
                    <li>Подбор линз под ваши задачи (офис, вождение, спорт)</li>
                </ul>
                <div class="price-block">
                    <div class="price-label">
                        <span class="price-desc">Сервис</span>
                        <span class="price-val">Бесплатно</span>
                    </div>
                    <a href="contact.php#feedback-form" class="btn">Выбрать Оправу</a>
                </div>
            </div>
            <div class="service-img-wrapper">
                <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=800&auto=format&fit=crop" alt="Подбор очков">
            </div>
        </div>

        <!-- Service 3: Lab/Repair -->
        <div class="service-row reveal">
            <div class="service-text">
                <h2>Лаборатория и Ремонт</h2>
                <p>Собственная мастерская позволяет нам изготавливать очки любой сложности в кратчайшие сроки. Сломалась любимая оправа? Мы постараемся ей помочь.</p>
                <ul class="service-features">
                    <li>Изготовление очков за 45 минут</li>
                    <li>Ультразвуковая чистка оправ</li>
                    <li>Замена носоупоров и винтов</li>
                    <li>Выправка геометрии оправы</li>
                </ul>
                <div class="price-block">
                    <div class="price-label">
                        <span class="price-desc">Ремонт от</span>
                        <span class="price-val">500 ₽</span>
                    </div>
                    <a href="contact.php#feedback-form" class="btn">Узнать Больше</a>
                </div>
            </div>
            <div class="service-img-wrapper">
                <img src="https://images.unsplash.com/photo-1591076482161-42ce6da69f67?q=80&w=800&auto=format&fit=crop" alt="Мастерская">
            </div>
        </div>

    </div>
</main>

<?php include 'includes/footer.php'; ?>
