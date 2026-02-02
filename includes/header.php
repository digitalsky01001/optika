<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPTIKA - Салон оптики в Майкопе</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- Swiper CSS (CDN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Three.js (CDN) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/contact.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/responsive.css?v=<?php echo time(); ?>">
    
    <style>
        /* CRITICAL FALLBACK STYLES */
        :root {
            --color-bg: #d9c8ae;
            --color-text-main: #3E2723;
            --color-accent: #C5A059;
            --color-white: #ffffff;
            --font-display: 'Playfair Display', serif;
        }
        
        /* Force Page Header Visibility */
        .page-header {
            background-color: #3E2723 !important;
            color: #ffffff !important;
            position: relative;
            z-index: 10;
        }
        .page-header h1 {
            color: #ffffff !important;
            opacity: 1 !important;
        }

        /* Header specfic inline styles for quick preview */
        .site-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 1.5rem 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        /* SCROLLED STATE: Dark & High Contrast */
        .site-header.scrolled {
            background-color: #3E2723; /* Solid Dark Coffee */
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        
        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--color-text-main);
            transition: color 0.3s ease;
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
        }
        .nav-links a {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 500;
            color: var(--color-text-main);
            transition: color 0.3s ease;
        }
        .nav-links a:hover {
            color: var(--color-accent);
        }

        /* Colors on Scroll */
        .site-header.scrolled .logo,
        .site-header.scrolled .nav-links a {
            color: #ffffff !important; /* Force white text */
        }
        .site-header.scrolled .nav-links a:hover {
            color: var(--color-accent) !important; /* Gold on hover */
        }

        /* FORCED LIGHT TEXT (For dark hero sections like About/Contact) */
        .site-header.light-text .logo,
        .site-header.light-text .nav-links a {
             color: #ffffff;
        }
        .site-header.light-text .nav-links a:hover {
             color: var(--color-accent);
        }
    </style>
</head>
<body>
    <header class="site-header <?php echo (isset($light_header_text) && $light_header_text) ? 'light-text' : ''; ?>">
        <div class="container header-inner">
            <a href="index.php" class="logo">OPTIKA<span class="text-accent">.</span></a>
            
            <!-- Desktop Nav -->
            <nav class="main-nav">
                <ul class="nav-links">
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="about.php">О нас</a></li>
                    <li><a href="services.php">Услуги</a></li>
                    <li><a href="products.php">Каталог</a></li>
                    <li><a href="contact.php">Контакты</a></li>
                </ul>
            </nav>

            <div class="header-actions">
                <div class="header-cta mobile-hide">
                    <a href="contact.php" class="btn" style="padding: 0.5rem 1.5rem; font-size: 0.8rem;">Записаться</a>
                </div>
                
                <!-- Burger Button -->
                <button class="burger-menu" id="burger-menu" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu Overlay -->
        <div class="mobile-menu" id="mobile-menu">
            <div class="mobile-menu-inner">
                <nav>
                    <ul class="mobile-nav-links">
                        <li><a href="index.php">Главная</a></li>
                        <li><a href="about.php">О нас</a></li>
                        <li><a href="services.php">Услуги</a></li>
                        <li><a href="products.php">Каталог</a></li>
                        <li><a href="contact.php">Контакты</a></li>
                    </ul>
                </nav>
                <div class="mobile-cta">
                     <a href="contact.php" class="btn">Записаться</a>
                </div>
            </div>
        </div>
    </header>
