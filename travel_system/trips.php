<?php include "lang.php"; ?>
<?php
include 'db.php';

// جلب البيانات مع ربط الجداول
$query = "SELECT trips.*, destinations.name as dest_name 
          FROM trips 
          LEFT JOIN destinations ON trips.destination_id = destinations.id 
          ORDER BY destinations.name";
$result = mysqli_query($conn, $query);

$grouped_trips = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $dest_name = $row['dest_name'] ?? 'وجهات أخرى';
        $grouped_trips[$dest_name][] = $row;
    }
}
$initial_display_count = 2; // عرض أول دولتين فقط في البداية
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo $translations['Explore your destinations | Travel Agency']; ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --main-blue: #2563eb;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            -webkit-tap-highlight-color: transparent;
        }

        /* ضبط سلايدر الصور للموبايل */
        .swiper-slide {
            width: 280px !important;
            height: auto;
        }

        @media (max-width: 640px) {
            .swiper-slide {
                width: 260px !important;
            }
        }

        /* تأثيرات الظهور التدريجي */
        .destination-section {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hidden-dest {
            display: none;
            opacity: 0;
            transform: translateY(30px);
        }

        /* تصميم البطاقة */
        .trip-card {
            transition: transform 0.3s ease, shadow 0.3s ease;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .trip-card:active {
            transform: scale(0.97);
        }

        /* تدرج لوني على الصورة */
        .img-overlay {
            background: linear-gradient(to bottom, transparent 50%, rgba(0, 0, 0, 0.7));
            position: absolute;
            inset: 0;
        }

        .no-results {
            display: none;
            text-align: center;
            padding: 60px 20px;
        }

        /* زر عرض المزيد الثابت في الأسفل */
        #loadMoreContainer {
            margin: 40px 0;
            display: flex;
            justify-content: center;
            width: 100%;
        }
    </style>
     <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
               <html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<style>
    [x-cloak] { display: none !important; }
</style>
    <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
</head>

<body class="pb-12">
    <nav id="main-nav" class="backdrop-blur-md fixed w-full z-[60] top-0 text-white bg-black/20 border-b border-white/10 transition-all duration-300 h-20 flex items-center" >
    <div class="max-w-7xl mx-auto px-4 w-full flex items-center justify-between">

        <div class="flex items-center">
            <img src="Sweet.jpg" alt="الشعار" class="h-12 w-auto object-contain rounded-xl shadow-sm">
        </div>
              <div class="relative inline-block text-left" x-data="{ open: false }">
    
    <button type="button" 
            @click="open = !open" 
            @click.away="open = false" 
            class="flex items-center gap-1 px-2 py-2.5 bg-white border border-gray-200 rounded-2xl shadow-sm hover:border-[#48D1CC] transition-all duration-300 group focus:outline-none">
        
        <div class="p-1.5 rounded-lg bg-[#48D1CC]/10 group-hover:bg-[#48D1CC]/20 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#48D1CC]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
            </svg>
        </div>

        <span class="text-sm font-bold text-gray-700 mx-1">  
            <?php 
                echo $lang == 'ar' ? 'العربية' : ($lang == 'fr' ? 'Français' : 'English'); 
            ?>
        </span>

        <svg xmlns="http://www.w3.org/2000/svg" :class="{'rotate-180': open}" class="w-4 h-4 text-gray-400 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div x-show="open" 
         x-cloak
         x-transition
         class="absolute right-0 mt-3 w-52 origin-top-right bg-white border border-gray-100 rounded-2xl shadow-2xl z-50 overflow-hidden ring-1 ring-black ring-opacity-5">
        
        <div class="p-1.5 space-y-1">
            <?php 
            $languages = [
                'ar' => ['name' => 'العربية', 'flag' => '🇸🇦'],
                'en' => ['name' => 'English', 'flag' => '🇺🇸'],
                'fr' => ['name' => 'Français', 'flag' => '🇫🇷'],
            ];

            foreach ($languages as $code => $info): 
                $isActive = ($lang == $code);
            ?>
                <a href="?lang=<?php echo $code; ?>" 
                   @click="open = false" 
                   class="flex items-center justify-between px-4 py-3 text-sm rounded-xl transition-all 
                          <?php echo $isActive ? 'bg-[#48D1CC]/10 text-[#48D1CC] font-semibold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-[#48D1CC]'; ?>">
                    
                    <span class="flex items-center gap-3">
                        <span><?php echo $info['flag']; ?></span> <?php echo $info['name']; ?>
                    </span>

                    <?php if ($isActive): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#48D1CC]" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

       <div class="hidden lg:flex items-center h-full text-[11px] font-bold uppercase tracking-[0.15em]">
            <a href="index.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['home']; ?></a>
            <a href="consular_invitation.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]">  <?php echo $translations['Consular invitation request']; ?></a>
            <a href="order_visa.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Visa request']; ?></a>
            <a href="trips_booking.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Request status']; ?></a>

            
            <a href="flight_bookings.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Flight ticket booking']; ?></a>
            <a href="trips.php" class="nav-link-effect nav-link-effect-active px-4 py-2 transition text-[#48D1CC]"><?php echo $translations['Organized trips']; ?></a>
            <a href="f3.php" class="nav-link-effect  px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Create a trip']; ?></a>

            <a href="contact.php" class="ml-6 bg-[#48D1CC] hover:bg-[#3ebbb9] px-6 py-2.5 rounded-full transition duration-300 shadow-lg shadow-[#48D1CC]/20 text-white"><?php echo $translations['contact']; ?></a>
        </div>

        <div class="lg:hidden">
            <button id="mobile-menu-button" class="w-11 h-11 flex items-center justify-center rounded-xl bg-white/10 hover:bg-white/20 transition-all">
                <i class="fa-solid fa-bars-staggered text-2xl text-white"></i>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="fixed top-0 right-0 h-screen w-[280px] bg-slate-900/95 backdrop-blur-2xl transform translate-x-full transition-transform duration-500 ease-[cubic-bezier(0.4,0,0.2,1)] z-[100] shadow-[-10px_0_40px_rgba(0,0,0,0.5)] flex flex-col border-l border-white/10 text-right">

        <div class="flex-none p-6 border-b border-white/10 flex items-center justify-between bg-white/5">
            <span class="font-black tracking-tighter text-xl text-[#48D1CC]">Sweet Travel</span>
            <button id="close-menu" class="w-10 h-10 flex items-center justify-center rounded-full bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white transition-all">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <div class="flex-grow overflow-y-auto overflow-x-hidden px-4 py-8 space-y-3">
            <a href="index.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide"><?php echo $translations['home']; ?></span>
            </a>

            <a href="consular_invitation.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide">  <?php echo $translations['Consular invitation request']; ?></span>
            </a>

            <a href="order_visa.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide"> <?php echo $translations['Visa request']; ?></span>
            </a>

            <a href="trips.php" class="flex items-center space-x-4 p-4 rounded-2xl bg-[#48D1CC] text-white shadow-xl shadow-[#48D1CC]/30 transition-all ">
                <span class="font-bold text-sm uppercase tracking-wide"> <?php echo $translations['Organized trips']; ?></span>
            </a>
             <a href="f3.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group ">
                <span class="font-medium text-sm uppercase tracking-wide"> <?php echo $translations['Create a trip']; ?></span>
            </a>
          
            <a href="flight_bookings.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide">  <?php echo $translations['Flight ticket booking']; ?></span>
            </a>
  <a href="trips_booking.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide"> <?php echo $translations['Request status']; ?></span>
            </a>

           
        </div>

        <div class="p-6 bg-black/20 border-t border-white/10">
            <a href="contact.php" class="w-full bg-[#48D1CC] text-white font-bold py-4 rounded-2xl flex items-center justify-center gap-3 shadow-lg active:scale-95 transition-all">
                <i class="fa-solid fa-comment-dots"></i>  <?php echo $translations['contact']; ?>
            </a>
        </div>
    </div>
</nav>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            loop: true,
            effect: "fade",
            fadeEffect: {
                crossFade: true
            },
            autoplay: {
                delay: 5000,
                disableOnInteraction: false
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev"
            },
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
                640: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3
                },
                1280: {
                    slidesPerView: 4
                }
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
    </style><br><br>
    <header class="relative bg-gradient-to-br from-[#48D1CC] to-[#36b5b1] pt-16 pb-28 px-6 rounded-b-[3rem] shadow-xl">
        <div class="max-w-4xl mx-auto text-center relative z-10">
            <h1 class="text-3xl md:text-5xl font-black text-white mb-6 leading-tight">
               <?php echo $translations['Where will you be?']; ?><span class="text-[#FFA500] drop-shadow-sm"><?php echo $translations['Your adventure']; ?></span> <?php echo $translations['next?']; ?>
            </h1>

            <div class="relative max-w-xl mx-auto -mb-36">
                <i class="fa-solid fa-magnifying-glass absolute right-6 top-1/2 -translate-y-1/2 text-[#48D1CC] text-lg"></i>

                <input type="text" id="destSearch" onkeyup="searchDestinations()"
                    placeholder="ابحث عن دولة"
                    class="w-full h-18 pr-14 pl-6 py-5 rounded-2xl shadow-2xl border-none outline-none bg-white text-slate-800 text-lg transition-all focus:ring-4 focus:ring-[#FFA500]/20">
            </div>
        </div>
    </header>

    <main id="destinationsContainer" class="max-w-6xl mx-auto mt-28">

        <div id="noResults" class="no-results">
            <i class="fa-solid fa-plane-slash text-5xl text-slate-200 mb-4"></i>
            <p class="text-slate-500 font-bold"><?php echo $translations['Sorry, we couldn’t find what you’re looking for.']; ?> </p>
        </div>

        <?php
        $counter = 0;
        foreach ($grouped_trips as $destination => $trips):
            $counter++;
            $hide_class = ($counter > $initial_display_count) ? 'hidden-dest' : '';
        ?>
            <div class="destination-section px-4 mb-14 <?php echo $hide_class; ?>" data-name="<?php echo htmlspecialchars($destination); ?>">
                <div class="flex items-center justify-between mb-6 px-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-[#48D1CC] text-white rounded-xl flex items-center justify-center shadow-lg shadow-[#48D1CC]/20">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <h2 class="text-2xl font-black text-slate-800"><?php echo htmlspecialchars($destination); ?></h2>
                    </div>
                    <span class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full">
                     <?php echo count($trips); ?>    <?php echo $translations['trips']; ?>
                    </span>
                </div>

                <div class="swiper mySwiper !overflow-visible">
                    <div class="swiper-wrapper">
                        <?php foreach ($trips as $trip):
                            $image_list = explode(';', $trip['image']);
                            $first_image = trim($image_list[0]);
                        ?>
                            <div class="swiper-slide p-2">
                                <div class="bg-white rounded-[2.5rem] overflow-hidden trip-card h-full flex flex-col shadow-sm border border-slate-50">
                                    <div class="relative h-60 w-full shrink-0">
                                        <img src="<?php echo htmlspecialchars($first_image); ?>" class="w-full h-full object-cover" loading="lazy">
                                        <div class="img-overlay"></div>
                                        <div class="absolute bottom-4 right-4 text-white">
                                            <p class="text-[10px] opacity-80 font-bold uppercase tracking-widest"><?php echo $translations['All-inclusive ticket']; ?></p>
                                        </div>
                                    </div>

                                    <div class="p-6 flex flex-col flex-grow">
                                        <h3 class="text-lg font-bold text-slate-800 mb-4 line-clamp-1">
                                            <?php echo htmlspecialchars($trip['title']); ?>
                                        </h3>

                                        <div class="mt-auto flex items-center justify-between">
                                            <div>
                                                <p class="text-[10px] text-slate-400 font-bold"><?php echo $translations['Total price']; ?></p>
                                                <span class="text-xl font-black text-[#3bb9b5]">
                                                    <?php echo number_format($trip['price'], 0); ?> <small class="text-xs">د.ج</small>
                                                </span>
                                            </div>
                                            <a href="reservation.php?id=<?php echo $trip['id']; ?>"
                                                class="bg-[#FFA500] hover:bg-[#FF8C00] text-white px-5 py-3 rounded-2xl font-bold text-sm shadow-md shadow-orange-200 active:scale-95 transition-all">
                                                <?php echo $translations['Booking']; ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (count($grouped_trips) > $initial_display_count): ?>
            <div id="loadMoreContainer" class="px-6 flex justify-center mt-10">
                <button id="loadMoreBtn" onclick="showNextTwoDestinations()"
                    class="w-full max-w-md py-4 bg-slate-900 text-white rounded-2xl font-bold shadow-xl flex items-center justify-center gap-3 transition-all hover:bg-[#FFA500] active:scale-95">
                    <span><?php echo $translations['Explore additional destinations']; ?></span>
                    <i class="fa-solid fa-arrow-down-long text-xs"></i>
                </button>
            </div>
        <?php endif; ?>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // تهيئة السلايدر
        const initSwiper = () => {
            new Swiper(".mySwiper", {
                slidesPerView: "auto",
                spaceBetween: 12,
                freeMode: true,
                grabCursor: true,
            });
        };
        initSwiper();

        // إظهار دولتين عند كل ضغطة
        function showNextTwoDestinations() {
            const hiddenSections = Array.from(document.querySelectorAll('.destination-section.hidden-dest'));
            const nextTwo = hiddenSections.slice(0, 2);

            nextTwo.forEach((section, index) => {
                section.style.display = 'block';
                setTimeout(() => {
                    section.classList.remove('hidden-dest');
                    section.style.opacity = '1';
                    section.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // إخفاء الزر إذا انتهت كل الوجهات
            if (hiddenSections.length <= 2) {
                document.getElementById('loadMoreContainer').style.display = 'none';
            }
        }

        // نظام البحث الذكي
        function searchDestinations() {
            let input = document.getElementById('destSearch').value.trim().toLowerCase();
            let sections = document.querySelectorAll('.destination-section');
            let loadMore = document.getElementById('loadMoreContainer');
            let noResults = document.getElementById('noResults');
            let foundCount = 0;

            sections.forEach(section => {
                let destName = section.getAttribute('data-name').toLowerCase();
                if (destName.includes(input)) {
                    section.style.display = 'block';
                    foundCount++;
                    if (input !== "") {
                        section.classList.remove('hidden-dest');
                        section.style.opacity = '1';
                        section.style.transform = 'translateY(0)';
                    }
                } else {
                    section.style.display = 'none';
                }
            });

            // إظهار رسالة "لا توجد نتائج"
            noResults.style.display = (foundCount > 0) ? 'none' : 'block';

            // إظهار أو إخفاء زر "عرض المزيد" بناءً على البحث
            if (loadMore) {
                const hasHidden = document.querySelectorAll('.destination-section.hidden-dest').length > 0;
                loadMore.style.display = (input === "" && hasHidden) ? 'flex' : 'none';
            }
        }
    </script>
</body>

</html>