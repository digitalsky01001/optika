<?php 
$light_header_text = true;
include 'includes/header.php'; 
?>

<main>
    <style>
        @keyframes gradientCatalog {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        /* Carousel Styles */
        .modal-img-container {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9f9f9;
        }
        .modal-img-wrapper {
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .modal-img-wrapper img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: opacity 0.3s ease;
        }
        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.8);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.2rem;
            color: #333;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            z-index: 10;
            transition: all 0.2s ease;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .carousel-btn:hover {
            background: #C5A059;
            color: white;
        }
        .prev-btn { left: 10px; }
        .next-btn { right: 10px; }
    </style>
    <section class="page-header" style="height: 60vh; min-height: 500px; display: flex; align-items: center; position: relative; overflow: hidden; background: linear-gradient(-45deg, #d9c8ae, #e6dace, #f0e6d9, #d9c8ae); background-size: 400% 400%; animation: gradientCatalog 15s ease infinite;">
        <div class="container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; height: 100%; align-items: center;">
            
            <div class="header-content reveal" style="z-index: 10;">
                <h1 style="font-size: 3.5rem; margin-bottom: 1rem; color: var(--color-text-main);">Коллекция <br> <span class="text-accent" style="font-style: italic;">Excellence</span></h1>
                <p style="color: var(--color-text-main); font-size: 1.1rem; opacity: 0.8; max-width: 500px; margin-bottom: 2rem;">
                    Откройте для себя мир высокой оптической моды. Оправы, которые меняют взгляд на мир.
                </p>
            </div>

            <div id="catalog-hero-container" style="width: 100%; height: 100%; position: relative; z-index: 5;">
                <canvas id="catalog-canvas" style="width: 100%; height: 100%; object-fit: contain;"></canvas>
            </div>
            
        </div>
    </section>

    <section class="catalog-section" style="padding: 4rem 0;">
        <div class="container catalog-container">
            
            <!-- Sidebar Filters -->
            <aside class="catalog-sidebar">
                <div class="sidebar-header mobile-only">
                    <h3>Фильтры</h3>
                    <button class="close-filters-btn">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <div class="filter-group">
                    <h4>Категория</h4>
                    <ul class="filter-list">
                        <li><a href="#" class="filter-link active" data-filter="all">Все товары</a></li>
                        <li><a href="#" class="filter-link" data-filter="sunglasses">Солнцезащитные</a></li>
                        <li><a href="#" class="filter-link" data-filter="frames">Оправы</a></li>
                        <li><a href="#" class="filter-link" data-filter="lenses">Контактные линзы</a></li>
                    </ul>
                </div>
                <div class="filter-group">
                    <h4>Бренд</h4>
                    <div class="checkbox-list">
                        <label class="custom-checkbox">
                            <input type="checkbox" name="brand" value="ray-ban">
                            <span class="checkmark"></span> Ray-Ban
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="brand" value="gucci">
                            <span class="checkmark"></span> Gucci
                        </label>
                        <label class="custom-checkbox">
                            <input type="checkbox" name="brand" value="prada">
                            <span class="checkmark"></span> Prada
                        </label>
                         <label class="custom-checkbox">
                            <input type="checkbox" name="brand" value="tom-ford">
                            <span class="checkmark"></span> Tom Ford
                        </label>
                         <label class="custom-checkbox">
                            <input type="checkbox" name="brand" value="vogue">
                            <span class="checkmark"></span> Vogue
                        </label>
                         <label class="custom-checkbox">
                            <input type="checkbox" name="brand" value="dolce">
                            <span class="checkmark"></span> Dolce & Gabbana
                        </label>
                         <label class="custom-checkbox">
                            <input type="checkbox" name="brand" value="acuvue">
                            <span class="checkmark"></span> Acuvue
                        </label>
                         <label class="custom-checkbox">
                            <input type="checkbox" name="brand" value="alcon">
                            <span class="checkmark"></span> Alcon
                        </label>
                    </div>
                </div>
                <div class="filter-group">
                    <h4>Цена до: <span id="price-val">50000</span> ₽</h4>
                    <div class="range-slider">
                        <input type="range" id="price-range" min="0" max="50000" step="1000" value="50000">
                    </div>
                </div>
            </aside>

            <!-- Mobile Filter Sticky Bar -->
            <div class="mobile-filter-bar">
                <div class="mobile-cats-scroll">
                    <a href="#" class="mobile-cat-pill active" data-filter="all">Все</a>
                    <a href="#" class="mobile-cat-pill" data-filter="sunglasses">Солнцезащитные</a>
                    <a href="#" class="mobile-cat-pill" data-filter="frames">Оправы</a>
                    <a href="#" class="mobile-cat-pill" data-filter="lenses">Линзы</a>
                </div>
                <button class="mobile-filter-toggle" id="mobile-filter-toggle">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="4" y1="21" x2="4" y2="14"></line>
                        <line x1="4" y1="10" x2="4" y2="3"></line>
                        <line x1="12" y1="21" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12" y2="3"></line>
                        <line x1="20" y1="21" x2="20" y2="16"></line>
                        <line x1="20" y1="12" x2="20" y2="3"></line>
                        <line x1="1" y1="14" x2="7" y2="14"></line>
                        <line x1="9" y1="8" x2="15" y2="8"></line>
                        <line x1="17" y1="16" x2="23" y2="16"></line>
                    </svg>
                </button>
            </div>

            <!-- Product Grid -->
            <div class="products-grid-wrapper">
                <div class="products-grid" id="product-grid">
                    <?php 
                    $products = [
                        // RAY-BAN
                        [
                            'id' => 1,
                            'name' => 'Ray-Ban Aviator Gradient', 
                            'price' => 16500, 
                            'brand' => 'ray-ban',
                            'category' => 'sunglasses',
                            'img' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1572635196237-14b3f281503f?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1473496169904-658ba7c44d8a?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Классические авиаторы с градиентными линзами. Идеальная защита и стиль, проверенный временем.'
                        ],
                        [
                            'id' => 2,
                            'name' => 'Ray-Ban Wayfarer Classic', 
                            'price' => 14500, 
                            'brand' => 'ray-ban',
                            'category' => 'sunglasses',
                            'img' => 'https://images.unsplash.com/photo-1577803645773-f96470509666?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1577803645773-f96470509666?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1534882175482-1250c6792347?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1509695507497-903c140c43b0?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Самая узнаваемая модель в истории солнцезащитных очков. Черная оправа, зеленые линзы G-15.'
                        ],
                        [
                            'id' => 3,
                            'name' => 'Ray-Ban Clubmaster', 
                            'price' => 15900, 
                            'brand' => 'ray-ban',
                            'category' => 'frames',
                            'img' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1604782206955-c236770f3f6e?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1591076482161-42ce6da69f67?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Винтажный стиль 50-х годов в современном исполнении. Подчеркивает интеллектуальный образ.'
                        ],
                        
                        // GUCCI
                        [
                            'id' => 4,
                            'name' => 'Gucci Oversize Geometric', 
                            'price' => 38000, 
                            'brand' => 'gucci',
                            'category' => 'sunglasses',
                            'img' => 'https://images.unsplash.com/photo-1625591348636-6d657530d173?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1625591348636-6d657530d173?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1508296695146-25e9436d08da?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1579038773867-044c489d9056?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Массивная геометрическая оправа в стиле 70-х. Логотип GG на дужках.'
                        ],
                        [
                            'id' => 5,
                            'name' => 'Gucci Cat Eye', 
                            'price' => 34500, 
                            'brand' => 'gucci',
                            'category' => 'frames',
                            'img' => 'https://images.unsplash.com/photo-1508296695146-25e9436d08da?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1508296695146-25e9436d08da?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1513686125049-53e5d070b4c7?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1625591348636-6d657530d173?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Изящная оправа "кошачий глаз" с золотым декором. Женственность в каждой детали.'
                        ],

                        // PRADA
                        [
                            'id' => 6,
                            'name' => 'Prada Linea Rossa', 
                            'price' => 24000, 
                            'brand' => 'prada',
                            'category' => 'sunglasses',
                            'img' => 'https://images.unsplash.com/photo-1509695507497-903c140c43b0?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1509695507497-903c140c43b0?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1572635196237-14b3f281503f?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1534882175482-1250c6792347?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Спортивный шик. Легкие материалы, прорезиненные вставки, идеальная посадка.'
                        ],
                        [
                            'id' => 7,
                            'name' => 'Prada Conceptual', 
                            'price' => 26500, 
                            'brand' => 'prada',
                            'category' => 'frames',
                            'img' => 'https://images.unsplash.com/photo-1591076482161-42ce6da69f67?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1591076482161-42ce6da69f67?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1604782206955-c236770f3f6e?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1563900350730-81f96408285c?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Минимализм и архитектурные формы. Для тех, кто ценит современное искусство.'
                        ],

                        // TOM FORD
                        [
                            'id' => 8,
                            'name' => 'Tom Ford Henry', 
                            'price' => 42000, 
                            'brand' => 'tom-ford',
                            'category' => 'sunglasses',
                            'img' => 'https://images.unsplash.com/photo-1473496169904-658ba7c44d8a?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1473496169904-658ba7c44d8a?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1563900350730-81f96408285c?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1577803645773-f96470509666?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Культовая модель, которую носил Дэниел Крейг в "007: Спектр".'
                        ],
                        [
                            'id' => 9,
                            'name' => 'Tom Ford Blue Block', 
                            'price' => 39000, 
                            'brand' => 'tom-ford',
                            'category' => 'frames',
                            'img' => 'https://images.unsplash.com/photo-1563900350730-81f96408285c?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1563900350730-81f96408285c?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1591076482161-42ce6da69f67?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Оправа с готовыми линзами, блокирующими синий свет. Стиль и польза.'
                        ],

                        // VOGUE
                        [
                            'id' => 10,
                            'name' => 'Vogue Gigi Hadid', 
                            'price' => 12500, 
                            'brand' => 'vogue',
                            'category' => 'sunglasses',
                            'img' => 'https://images.unsplash.com/photo-1556306535-0f09a537f0a3?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1556306535-0f09a537f0a3?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1572635196237-14b3f281503f?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1509695507497-903c140c43b0?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Лимитированная коллекция. Узкая оправа в стиле 90-х.'
                        ],
                        [
                            'id' => 11,
                            'name' => 'Vogue Metallic', 
                            'price' => 9800, 
                            'brand' => 'vogue',
                            'category' => 'frames',
                            'img' => 'https://images.unsplash.com/photo-1604782206955-c236770f3f6e?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1604782206955-c236770f3f6e?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1591076482161-42ce6da69f67?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1563900350730-81f96408285c?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Тонкая металлическая оправа. Легкая, почти невесомая и очень актуальная.'
                        ],

                        // DOLCE
                        [
                            'id' => 12,
                            'name' => 'Dolce & Gabbana Baroque', 
                            'price' => 45000, 
                            'brand' => 'dolce',
                            'category' => 'sunglasses',
                            'img' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1625591348636-6d657530d173?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1508296695146-25e9436d08da?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Роскошный декор в стиле барокко. Для тех, кто не боится быть в центре внимания.'
                        ],
                        [
                            'id' => 13,
                            'name' => 'Dolce & Gabbana Daily', 
                            'price' => 28000, 
                            'brand' => 'dolce',
                            'category' => 'frames',
                            'img' => 'https://images.unsplash.com/photo-1513686125049-53e5d070b4c7?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1513686125049-53e5d070b4c7?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1508296695146-25e9436d08da?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1563900350730-81f96408285c?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Классическая коричневая оправа. Строгость и элегантность.'
                        ],
                         // Extra
                        [
                            'id' => 14,
                            'name' => 'Ray-Ban Round Metal', 
                            'price' => 15200, 
                            'brand' => 'ray-ban',
                            'category' => 'sunglasses',
                            'img' => 'https://images.unsplash.com/photo-1534882175482-1250c6792347?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1534882175482-1250c6792347?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1572635196237-14b3f281503f?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1577803645773-f96470509666?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Ретро-стиль, вдохновленный контркультурой 60-х. Круглая форма.'
                        ],
                         [
                            'id' => 15,
                            'name' => 'Gucci Square', 
                            'price' => 32000, 
                            'brand' => 'gucci',
                            'category' => 'frames',
                            'img' => 'https://images.unsplash.com/photo-1579038773867-044c489d9056?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1579038773867-044c489d9056?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1625591348636-6d657530d173?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1591076482161-42ce6da69f67?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Квадратная оправа для уверенных в себе. Четкие линии и премиальный ацетат.'
                        ],
                        
                        // LENSES
                        [
                            'id' => 16,
                            'name' => 'Acuvue Oasys (6 шт)', 
                            'price' => 2500, 
                            'brand' => 'acuvue',
                            'category' => 'lenses',
                            'img' => 'https://images.unsplash.com/photo-1616353329119-460f6e2a2456?q=80&w=800&auto=format&fit=crop', 
                            'images' => [
                                'https://images.unsplash.com/photo-1616353329119-460f6e2a2456?q=80&w=800&auto=format&fit=crop',
                                'https://plus.unsplash.com/premium_photo-1675276686000-fa2c2560e704?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Двухнедельные контактные линзы с технологией Hydraclear Plus. Максимальный комфорт.'
                        ],
                        [
                            'id' => 17,
                            'name' => 'Acuvue 1-Day Moist (30 шт)', 
                            'price' => 3200, 
                            'brand' => 'acuvue',
                            'category' => 'lenses',
                            'img' => 'https://plus.unsplash.com/premium_photo-1675276686000-fa2c2560e704?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://plus.unsplash.com/premium_photo-1675276686000-fa2c2560e704?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1616353329119-460f6e2a2456?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1591076482161-42ce6da69f67?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Однодневные линзы. Свежесть и увлажнение на весь день. Идеальны для аллергиков.'
                        ],
                        [
                            'id' => 18,
                            'name' => 'Dailies Total 1 (30 шт)', 
                            'price' => 3800, 
                            'brand' => 'alcon',
                            'category' => 'lenses',
                            'img' => 'https://images.unsplash.com/photo-1582233479366-6d38bc390a08?q=80&w=800&auto=format&fit=crop',
                            'images' => [
                                'https://images.unsplash.com/photo-1582233479366-6d38bc390a08?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1616353329119-460f6e2a2456?q=80&w=800&auto=format&fit=crop',
                                'https://images.unsplash.com/photo-1577803645773-f96470509666?q=80&w=800&auto=format&fit=crop'
                            ],
                            'desc' => 'Первые и единственные водоградиентные контактные линзы. Вы не почувствуете их на глазах.'
                        ],
                    ];

                    foreach($products as $p): ?>
                    <div class="product-card reveal" 
                         data-id="<?php echo $p['id']; ?>"
                         data-price="<?php echo $p['price']; ?>"
                         data-brand="<?php echo $p['brand']; ?>"
                         data-category="<?php echo $p['category']; ?>">
                        
                        <div class="product-img-wrapper">
                            <img src="<?php echo $p['img']; ?>" alt="<?php echo $p['name']; ?>">
                             <div class="product-overlay">
                                <button class="btn-view" onclick="openProductModal(<?php echo htmlspecialchars(json_encode($p)); ?>)">Подробнее</button>
                            </div>
                        </div>
                        <div class="product-details">
                            <h4><?php echo $p['name']; ?></h4>
                            <p class="price"><?php echo number_format($p['price'], 0, ',', ' '); ?> ₽</p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                 <div id="no-results" style="display:none; text-align:center; padding: 2rem; width: 100%;">
                    <h3>Ничего не найдено</h3>
                    <p>Попробуйте изменить параметры фильтрации.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Product Modal -->
<div id="product-modal" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <div class="modal-body">
            <div class="modal-img-container">
                <button class="carousel-btn prev-btn">&lt;</button>
                <div class="modal-img-wrapper">
                    <img id="modal-img" src="" alt="">
                </div>
                <button class="carousel-btn next-btn">&gt;</button>
            </div>
            <div class="modal-info">
                <h2 id="modal-title">Product Name</h2>
                <p id="modal-price" class="text-accent price-lg">0 ₽</p>
                <div class="modal-desc">
                    <p id="modal-desc-text">Description goes here...</p>
                </div>
                <div class="modal-features">
                    <ul>
                        <li>100% Оригинал</li>
                        <li>Гарантия 1 год</li>
                        <li>Футляр в комплекте</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
