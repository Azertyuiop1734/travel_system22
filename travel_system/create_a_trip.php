<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
       <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
</head>
<body>
    
<style>
         .btn-hover-effect {
            transition: all 0.3s ease;
        }
        .btn-hover-effect:hover {
            background-color: #1a365d; 
            letter-spacing: 1px;
        }

         .nav-scrolled {
            background: rgba(0, 0, 0, 0.85) !important;
            height: 70px !important;
            backdrop-filter: blur(10px);
        }
        .nav-link-effect {
            position: relative;
        }
        .nav-link-effect::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: #3b82f6;
            transition: width 0.3s ease;
        }
        .nav-link-effect:hover::after {
            width: 100%;
        }
nav img {
    height: 55px;            
    padding: 6px 10px;         
    background: white;        
    border-radius: 20px;      
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); 
    transition: all 0.3s ease;
}

nav img:hover {
    transform: scale(1.08);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
}

    </style>

<nav id="main-nav" class="backdrop-blur-md fixed w-full z-[60] top-0 text-white bg-black/20 border-b border-white/10 transition-all duration-300 h-20 flex items-center">
    <div class="max-w-7xl mx-auto px-4 w-full flex items-center justify-between">

        <div class="flex items-center">
            <img src="Sweet.jpg" alt="الشعار" class="h-12 w-auto object-contain rounded-xl shadow-sm">
        </div>

        <div class="hidden lg:flex items-center h-full text-[11px] font-bold uppercase tracking-[0.15em]">

            <a href="index.php" class="nav-link-effect px-4 py-2 transition hover:text-blue-400">
                الرئيسية
            </a>

            <a href="consular_invitation.php" class="nav-link-effect px-4 py-2 transition hover:text-blue-400">
                طلب دعوة قنصلية
            </a>

            <a href="order_visa.php" class="nav-link-effect px-4 py-2 transition hover:text-blue-400">
                طلب فيزا
            </a>

            <a href="trips.php" class="nav-link-effect px-4 py-2 transition hover:text-blue-400">
                الرحلات المنظمة
            </a>

            <a href="create_a_trip.php" class="nav-link-effect px-4 py-2 transition text-blue-400 border-b-2 border-blue-400">
                إنشاء رحلة
            </a>

            <a href="contact.php"
               class="ml-6 bg-blue-600 hover:bg-blue-700 px-6 py-2.5 rounded-full transition duration-300 shadow-lg shadow-blue-600/20">
                اتصل بنا
            </a>
        </div>

        <div class="lg:hidden">
            <button id="mobile-menu-button"
                class="w-11 h-11 flex items-center justify-center rounded-xl bg-white/10 hover:bg-white/20 transition-all">
                <i class="fa-solid fa-bars-staggered text-2xl"></i>
            </button>
        </div>
    </div>

    <div id="mobile-menu"
        class="fixed top-0 right-0 h-screen w-[280px] bg-slate-900/95 backdrop-blur-2xl transform translate-x-full transition-transform duration-500 z-[100] shadow-[-10px_0_40px_rgba(0,0,0,0.5)] flex flex-col border-l border-white/10">

        <div class="flex-none p-6 border-b border-white/10 flex items-center justify-between bg-white/5">
            <span class="font-black tracking-tighter text-xl text-white">Sweet Travel</span>
            <button id="close-menu"
                class="w-10 h-10 flex items-center justify-center rounded-full bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white transition-all">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <div class="flex-grow overflow-y-auto overflow-x-hidden px-4 py-8 space-y-3">

            <a href="index.php"
               class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-blue-400 transition-all">
                <span class="font-medium text-sm uppercase tracking-wide">الرئيسية</span>
            </a>

            <a href="consular_invitation.php"
               class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-blue-400 transition-all">
                <span class="font-medium text-sm uppercase tracking-wide">طلب دعوة قنصلية</span>
            </a>

            <a href="order_visa.php"
               class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-blue-400 transition-all">
                <span class="font-medium text-sm uppercase tracking-wide">طلب فيزا</span>
            </a>

            <a href="trips.php"
               class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-blue-400 transition-all">
                <span class="font-medium text-sm uppercase tracking-wide">الرحلات المنظمة</span>
            </a>

            <a href="create_a_trip.php"
               class="flex items-center space-x-4 p-4 rounded-2xl bg-blue-600 text-white shadow-xl shadow-blue-600/30 transition-all">
                <span class="font-bold text-sm uppercase tracking-wide">إنشاء رحلة</span>
            </a>

        </div>

        <div class="p-6 bg-black/20 border-t border-white/10">
            <a href="contact.php"
               class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold py-4 rounded-2xl flex items-center justify-center gap-3 shadow-lg transition-all active:scale-95">
                <i class="fa-solid fa-comment-dots"></i> اتصل بنا
            </a>
        </div>

    </div>

    <div id="overlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden z-[90] transition-all duration-500"></div>
</nav>


     <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            loop: true,
            effect: "fade",
            fadeEffect: { crossFade: true },
            autoplay: { delay: 5000, disableOnInteraction: false },
            navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
        });

        new Swiper(".cardsSwiper", {
            slidesPerView: 1,
            spaceBetween: 25,
            loop: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
                dynamicBullets: true,
            },
            autoplay: {
                delay: 4000,
                disableOnInteraction: true,
            },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
                1280: { slidesPerView: 4 }
            }
        });

        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        const closeBtn = document.getElementById('close-menu');
        const overlay = document.getElementById('overlay');
        const nav = document.getElementById('main-nav');

        function toggleMenu() {
            menu.classList.toggle('translate-x-full');
            overlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        }

        btn.addEventListener('click', toggleMenu);
        closeBtn.addEventListener('click', toggleMenu);
        overlay.addEventListener('click', toggleMenu);

        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                nav.classList.add('nav-scrolled');
            } else {
                nav.classList.remove('nav-scrolled');
            }
        });
    </script>
</body>
</html>