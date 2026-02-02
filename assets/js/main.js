document.addEventListener('DOMContentLoaded', () => {
    // Register GSAP plugins
    gsap.registerPlugin(ScrollTrigger);

    console.log('Optika website script loaded.');

    // Basic GSAP Enter Animation
    gsap.from("body", { opacity: 0, duration: 0.8, ease: "power2.out" });

    // Header scroll effect
    const header = document.querySelector('.site-header');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    // Swiper Init
    const swiper = new Swiper(".mySwiper", {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true, /* Infinite loop enabled */
        navigation: {
            nextEl: ".swiper-button-next-custom",
            prevEl: ".swiper-button-prev-custom",
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
            },
            768: {
                slidesPerView: 3,
            },
            1024: {
                slidesPerView: 3, /* Standard 3 columns as requested */
            },
        },
    });

    // Animation Triggers
    gsap.utils.toArray('.category-card').forEach((card, i) => {
        gsap.from(card, {
            scrollTrigger: {
                trigger: card,
                start: "top 85%",
            },
            y: 50,
            opacity: 0,
            duration: 0.6,
            delay: i * 0.1
        });
    });

    // Reveal on scroll (simpler class based)
    const reveals = document.querySelectorAll('.reveal');
    const revealOnScroll = () => {
        const windowHeight = window.innerHeight;
        const elementVisible = 150;
        reveals.forEach((reveal) => {
            const elementTop = reveal.getBoundingClientRect().top;
            if (elementTop < windowHeight - elementVisible) {
                reveal.classList.add('active');
            }
        });
    };
    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll(); // Trigger once on load

    // 3D Scene (Simple Placeholder logic if Three.js is used)
    // 3D Scene Initialization
    function init3DScene(canvasId) {
        const canvas = document.getElementById(canvasId);
        if (canvas && typeof THREE !== 'undefined') {
            const scene = new THREE.Scene();
            // Adjust camera based on container size, not window
            const container = canvas.parentElement;
            const aspect = container.clientWidth / container.clientHeight;
            const camera = new THREE.PerspectiveCamera(75, aspect, 0.1, 1000);

            const renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
            renderer.setSize(container.clientWidth, container.clientHeight);
            renderer.setPixelRatio(window.devicePixelRatio);

            // Add lighting
            const ambientLight = new THREE.AmbientLight(0xffffff, 0.7);
            scene.add(ambientLight);

            const pointLight = new THREE.PointLight(0xffffff, 1);
            pointLight.position.set(10, 10, 10);
            scene.add(pointLight);

            // Add Floating Glasses Effect
            const glassesGroup = new THREE.Group();

            // Materials
            const frameMaterial = new THREE.MeshStandardMaterial({
                color: 0xC5A059, // Gold
                roughness: 0.2,
                metalness: 0.9,
                side: THREE.DoubleSide
            });

            const lensMaterial = new THREE.MeshPhysicalMaterial({
                color: 0x22aaff,
                transmission: 0.2,
                opacity: 0.3,
                metalness: 0,
                roughness: 0,
                ior: 1.5,
                thickness: 0.1,
                specularIntensity: 1,
                transparent: true,
                side: THREE.DoubleSide
            });

            // 1. Rims (Left & Right)
            const rimRadius = 3.5;
            const rimTube = 0.3;
            const rimGeometry = new THREE.TorusGeometry(rimRadius, rimTube, 16, 100);

            const leftRim = new THREE.Mesh(rimGeometry, frameMaterial);
            leftRim.position.x = -4.5;

            const rightRim = new THREE.Mesh(rimGeometry, frameMaterial);
            rightRim.position.x = 4.5;

            // 2. Lenses
            const lensGeometry = new THREE.CircleGeometry(rimRadius - 0.2, 32);
            const leftLens = new THREE.Mesh(lensGeometry, lensMaterial);
            leftLens.position.x = -4.5;

            const rightLens = new THREE.Mesh(lensGeometry, lensMaterial);
            rightLens.position.x = 4.5;

            // 3. Bridge
            const bridgeGeometry = new THREE.CylinderGeometry(0.2, 0.2, 2, 8);
            const bridge = new THREE.Mesh(bridgeGeometry, frameMaterial);
            bridge.rotation.z = Math.PI / 2;
            bridge.position.x = 0;

            // Assemble Group
            glassesGroup.add(leftRim);
            glassesGroup.add(rightRim);
            glassesGroup.add(leftLens);
            glassesGroup.add(rightLens);
            glassesGroup.add(bridge);

            scene.add(glassesGroup);

            // Camera Positioning
            if (canvasId === 'catalog-canvas' && window.innerWidth > 768) {
                camera.position.z = 18; // Catalog PC: Zoomed in closer
            } else if (canvasId === 'hero-canvas' && window.innerWidth >= 768 && window.innerWidth <= 1024) {
                camera.position.z = 28; // iPad/Tablet Main Page: Closer view
            } else if (canvasId === 'catalog-canvas' && window.innerWidth <= 768) {
                camera.position.z = 15; // Catalog Mobile: Zoomed in
            } else {
                camera.position.z = 20; // Default (Mobile & Desktop Main)
            }

            // Animation Loop
            function animate() {
                requestAnimationFrame(animate);
                // Gentle floating rotation (Slower)
                glassesGroup.rotation.y += 0.002; // Reduced from 0.005
                glassesGroup.rotation.x = Math.sin(Date.now() * 0.0005) * 0.05; // Reduced speed and amplitude
                glassesGroup.rotation.z = Math.cos(Date.now() * 0.0004) * 0.02; // Reduced speed and amplitude

                renderer.render(scene, camera);
            }
            animate();

            // Responsive Resize
            window.addEventListener('resize', () => {
                if (!container) return;
                const newAspect = container.clientWidth / container.clientHeight;
                camera.aspect = newAspect;
                camera.updateProjectionMatrix();
                renderer.setSize(container.clientWidth, container.clientHeight);
            });
        }
    }

    // Initialize on both pages if element exists
    init3DScene('hero-canvas');
    init3DScene('catalog-canvas');

    // Burger Menu Logic
    const burger = document.getElementById('burger-menu');
    const mobileMenu = document.getElementById('mobile-menu');

    if (burger && mobileMenu) {
        burger.addEventListener('click', () => {
            burger.classList.toggle('active');
            mobileMenu.classList.toggle('active');
            document.body.classList.toggle('no-scroll');
        });

        // Close menu when clicking links
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                burger.classList.remove('active');
                mobileMenu.classList.remove('active');
                document.body.classList.remove('no-scroll');
            });
        });
    }

    // CATALOG FILTERS
    const categoryLinks = document.querySelectorAll('.filter-link');
    const productGrid = document.querySelector('.products-grid');
    const productCards = document.querySelectorAll('.product-card');
    const brandCheckboxes = document.querySelectorAll('.sidebar-filter input[type="checkbox"]');
    const priceRange = document.getElementById('price-range');
    const priceValDisplay = document.getElementById('price-val');

    if (!productGrid) return; // Exit if not on catalog page

    let currentCategory = 'all';

    function filterProducts() {
        const selectedBrands = Array.from(brandCheckboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.value);

        const maxPrice = priceRange ? parseInt(priceRange.value) : 100000;

        let visibleCount = 0;

        productCards.forEach(card => {
            const cardCategory = card.dataset.category;
            const cardBrand = card.dataset.brand;
            const cardPrice = parseInt(card.dataset.price);

            let isVisible = true;

            // Category Filter
            if (currentCategory !== 'all' && cardCategory !== currentCategory) {
                isVisible = false;
            }

            // Brand Filter
            if (selectedBrands.length > 0 && !selectedBrands.includes(cardBrand)) {
                isVisible = false;
            }

            // Price Filter
            if (cardPrice > maxPrice) {
                isVisible = false;
            }

            if (isVisible) {
                card.style.display = 'block';
                // Trigger animation reset
                gsap.to(card, { opacity: 1, y: 0, duration: 0.4 });
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Category Events
    categoryLinks.forEach(link => {
        // Set initial active state based on URL hash or default
        if (link.dataset.filter === 'all' && currentCategory === 'all') {
            link.classList.add('active');
        }

        link.addEventListener('click', (e) => {
            e.preventDefault();
            // Active class toggle
            categoryLinks.forEach(l => l.classList.remove('active'));
            link.classList.add('active');

            // Set filter
            currentCategory = link.dataset.filter;
            filterProducts();
        });
    });

    // Brand Events
    brandCheckboxes.forEach(cb => {
        cb.addEventListener('change', filterProducts);
    });

    // Price Events
    if (priceRange) {
        priceRange.addEventListener('input', (e) => {
            if (priceValDisplay) priceValDisplay.textContent = e.target.value;
            filterProducts();
        });
    }

    // Initial Filter Run
    filterProducts();

    // --- MOBILE FILTER LOGIC ---
    const mobilePills = document.querySelectorAll('.mobile-cat-pill');
    const mobileToggle = document.getElementById('mobile-filter-toggle');
    const sidebar = document.querySelector('.catalog-sidebar');

    if (mobilePills.length > 0) {
        mobilePills.forEach(pill => {
            pill.addEventListener('click', (e) => {
                e.preventDefault();
                mobilePills.forEach(p => p.classList.remove('active'));
                pill.classList.add('active');

                const targetFilter = pill.dataset.filter;
                currentCategory = targetFilter;
                filterProducts();
            });
        });
    }

    if (mobileToggle && sidebar) {
        const closeBtn = sidebar.querySelector('.close-filters-btn');
        const closeSidebar = () => sidebar.classList.remove('active');
        if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
        mobileToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    }
});

// Carousel State
let currentProduct = null;
let currentImageIndex = 0;
const modal = document.getElementById('product-modal');
const modalImg = document.getElementById('modal-img');
const modalTitle = document.getElementById('modal-title');
const modalPrice = document.getElementById('modal-price');
const modalDesc = document.getElementById('modal-desc-text');
const closeModal = document.querySelector('.close-modal');
const prevBtn = document.querySelector('.prev-btn');
const nextBtn = document.querySelector('.next-btn');

if (closeModal) {
    closeModal.addEventListener('click', () => {
        modal.style.display = "none";
        document.body.style.overflow = "auto";
    });
}
if (modal) {
    window.addEventListener('click', (e) => {
        if (e.target == modal) {
            modal.style.display = "none";
            document.body.style.overflow = "auto";
        }
    });
}

function updateCarousel() {
    if (!currentProduct || !currentProduct.images || currentProduct.images.length === 0) return;
    if (currentImageIndex < 0) currentImageIndex = currentProduct.images.length - 1;
    if (currentImageIndex >= currentProduct.images.length) currentImageIndex = 0;
    modalImg.src = currentProduct.images[currentImageIndex];
}

if (prevBtn) {
    prevBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        currentImageIndex--;
        updateCarousel();
    });
}
if (nextBtn) {
    nextBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        currentImageIndex++;
        updateCarousel();
    });
}

function openProductModal(product) {
    if (!modal) return;
    currentProduct = product;
    currentImageIndex = 0;
    if (!currentProduct.images) {
        currentProduct.images = [product.img];
    }
    updateCarousel();
    modalTitle.textContent = product.name;
    modalPrice.textContent = new Intl.NumberFormat('ru-RU').format(product.price) + ' ₽';
    modalDesc.textContent = product.desc;
    modal.style.display = "block";
    document.body.style.overflow = "hidden";
}

// --- CONTACT PAGE LOGIC ---
document.addEventListener('DOMContentLoaded', () => {
    const statusBadge = document.getElementById('status-badge');
    if (statusBadge) {
        const now = new Date();
        const hours = now.getHours();
        const isOpen = hours >= 10 && hours < 20;

        if (isOpen) {
            statusBadge.style.background = '#e6f4ea';
            statusBadge.style.color = '#1e8e3e';
            statusBadge.textContent = 'Открыто сейчас';
        } else {
            statusBadge.style.background = '#fce8e6';
            statusBadge.style.color = '#c5221f';
            statusBadge.textContent = 'Сейчас закрыто';
        }
    }

    /* Phone Mask & Validation */
    const phoneInput = document.querySelector('input[name="phone"]');
    if (phoneInput) {
        phoneInput.addEventListener('input', (e) => {
            let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
            if (!x[2] && x[1] !== '') {
                e.target.value = x[1] === '7' ? '+7' : '+7';
            } else {
                e.target.value = !x[2] ? x[1] : '+7 (' + x[2] + (x[3] ? ') ' + x[3] : '') + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
            }
        });

        phoneInput.addEventListener('keydown', (e) => {
            const allowedKeys = ['Backspace', 'ArrowLeft', 'ArrowRight', 'Tab', 'Delete'];
            if (allowedKeys.includes(e.key)) return;
            if (!/\d/.test(e.key) && !e.ctrlKey) {
                e.preventDefault();
            }
        });
    }

    // Validation on Form Submit
    const form = document.querySelector('.contact-form');
    if (form) {
        form.addEventListener('submit', (e) => {
            let hasError = false;
            let errorMessage = '';

            // 1. Phone Validation
            if (phoneInput) {
                const rawPhone = phoneInput.value.replace(/\D/g, '');
                if (rawPhone.length < 11) {
                    hasError = true;
                    errorMessage = 'Пожалуйста, введите корректный номер телефона полностью.';
                }
            }

            // 2. Name Validation
            const nameInput = document.querySelector('input[name="name"]');
            if (nameInput) {
                const nameValue = nameInput.value.trim();
                const nameRegex = /^[a-zA-Zа-яА-ЯёЁ\s\-]+$/;
                if (!nameRegex.test(nameValue)) {
                    hasError = true;
                    errorMessage = 'Имя может содержать только буквы, пробелы и дефис.';
                }
            }

            if (hasError) {
                e.preventDefault();
                alert(errorMessage);
                if (nameInput && errorMessage.includes('Имя')) {
                    nameInput.focus();
                } else if (phoneInput) {
                    phoneInput.focus();
                }
            }
        });
    }
});