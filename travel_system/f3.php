<?php include "lang.php"; ?>
<?php
require_once(__DIR__ . "/db.php");

$search_query = "";
$results = [];

if (isset($_POST['full_name'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $search_query = $full_name;

    // توحيد الاستعلام مع معالجة الـ Collation واختلاف أسماء الأعمدة
    $sql = "(SELECT 
                CONVERT(full_name USING utf8mb4) as full_name, 
                CONVERT(state USING utf8mb4) as status, 
                CONVERT(rejection_reason USING utf8mb4) as rejection_reason, 
                booking_date, 
                'عام' as type, 
                'حالي' as source 
             FROM bookings 
             WHERE full_name LIKE '%$full_name%')
            UNION ALL
            (SELECT 
                CONVERT(full_name USING utf8mb4) as full_name, 
                CONVERT(state USING utf8mb4) as status, 
                CONVERT(rejection_reason USING utf8mb4) as rejection_reason, 
                booking_date, 
                'عام' as type, 
                'مؤرشف' as source 
             FROM bookings_archive 
             WHERE full_name LIKE '%$full_name%')
            UNION ALL
            (SELECT 
                CONVERT(full_name USING utf8mb4) as full_name, 
                CONVERT(status USING utf8mb4) as status, 
                CONVERT(rejection_reason USING utf8mb4) as rejection_reason, 
                booking_date, 
                CONVERT(type USING utf8mb4) as type, 
                'حالي' as source 
             FROM flights_trips_bookings 
             WHERE full_name LIKE '%$full_name%')
            UNION ALL
            (SELECT 
                CONVERT(full_name USING utf8mb4) as full_name, 
                CONVERT(status USING utf8mb4) as status, 
                CONVERT(rejection_reason USING utf8mb4) as rejection_reason, 
                booking_date, 
                CONVERT(type USING utf8mb4) as type, 
                'مؤرشف' as source 
             FROM archive_flights_trips_bookings 
             WHERE full_name LIKE '%$full_name%')
            ORDER BY booking_date DESC";

    $res = mysqli_query($conn, $sql);
    
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $results[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $translations['Reservation check']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>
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
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
               <html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<style>
    [x-cloak] { display: none !important; }
</style>
    <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
</head>
<body class="bg-gray-50 min-h-screen">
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

            <a href="f3.php" class="nav-link-effect nav-link-effect-active px-4 py-2 transition text-[#48D1CC]"><?php echo $translations['Request status']; ?></a>
            
            <a href="flight_bookings.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Flight ticket booking']; ?></a>
            <a href="trips.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Organized trips']; ?></a>
            <a href="trips_booking.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Create a trip']; ?></a>
            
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

            <a href="trips.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide"> <?php echo $translations['Organized trips']; ?></span>
            </a>
            
            <a href="trips_booking.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide"> <?php echo $translations['Create a trip']; ?></span>
            </a>

            <a href="flight_bookings.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide">  <?php echo $translations['Flight ticket booking']; ?></span>
            </a>

            <a href="f3.php" class="flex items-center space-x-4 p-4 rounded-2xl bg-[#48D1CC] text-white shadow-xl shadow-[#48D1CC]/30 transition-all">
                <span class="font-bold text-sm uppercase tracking-wide"> <?php echo $translations['Request status']; ?></span>
            </a>
        </div>

        <div class="p-6 bg-black/20 border-t border-white/10">
            <a href="contact.php" class="w-full bg-[#48D1CC] text-white font-bold py-4 rounded-2xl flex items-center justify-center gap-3 shadow-lg active:scale-95 transition-all">
                <i class="fa-solid fa-comment-dots"></i>  <?php echo $translations['contact']; ?>
            </a>
        </div>
    </div>
</nav>
    <header class="bg-white border-b p-4 sticky top-0 z-50 shadow-sm">
        <div class="max-w-2xl mx-auto flex items-center justify-between">
            <a href="index.php" class="text-blue-600 font-bold"><i class="fas fa-arrow-right ml-2"></i><?php echo $translations['home']; ?></a>
            <h1 class="text-lg font-bold text-gray-800 text-center"> <?php echo $translations['Search results']; ?></h1>
            <div class="w-10"></div>
        </div>
    </header>

   <main class="max-w-2xl mx-auto p-4 mt-6">
    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 mb-10">
        <form action="" method="POST" class="space-y-6">
            <div class="text-center space-y-2">
                <label class="block text-gray-700 font-bold text-lg"><?php echo $translations['Check application status']; ?></label>
                <p class="text-gray-400 text-sm italic"><?php echo $translations['Please enter the full name as written on the biometric card']; ?><span class="text-[#48D1CC] font-bold"><?php echo $translations['(in Latin alphabet / in French) ']; ?></span></p>
            </div>

            <div class="relative group">
                <div class="absolute inset-y-0 right-0 pr-5 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#48D1CC] transition-colors">
                    <i class="fas fa-user-tag text-xl"></i>
                </div>
                <input type="text" name="full_name" required 
                    placeholder="مثال:  LOT ISMAIL"
                    value="<?= htmlspecialchars($search_query) ?>"
                    class="w-full pr-14 pl-5 py-5 rounded-2xl border-2 border-gray-50 bg-gray-50 focus:bg-white focus:border-[#48D1CC] focus:ring-4 focus:ring-[#48D1CC]/5 outline-none transition-all text-center text-xl font-bold text-gray-800 uppercase tracking-wide placeholder:normal-case placeholder:font-normal placeholder:text-gray-300">
            </div>

            <button type="submit" class="w-full bg-[#48D1CC] text-white font-extrabold py-5 rounded-2xl shadow-lg shadow-[#48D1CC]/20 hover:bg-[#3bb9b5] hover:-translate-y-1 active:scale-95 transition-all flex items-center justify-center gap-3">
                <i class="fas fa-magnifying-glass"></i>
                <span><?php echo $translations['Search in all records']; ?></span>
            </button>
        </form>
    </div>

    <?php if (isset($_POST['full_name'])): ?>
        <div class="space-y-6">
            <h3 class="text-gray-400 font-bold text-xs uppercase tracking-[0.2em] px-2"><?php echo $translations['Available search results']; ?></h3>
            
            <?php if (count($results) > 0): ?>
                <?php foreach ($results as $row): ?>
                    <?php 
                        $current_status = trim(mb_strtolower($row['status'])); 
                        $is_accepted = ($current_status == 'accepted' || $current_status == 'مقبول');
                        $is_rejected = ($current_status == 'rejected' || $current_status == 'مرفوض');
                    ?>
                    
                    <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden relative group transition-all hover:shadow-md">
                        <div class="absolute top-0 right-0 bottom-0 w-2 
                            <?= $is_accepted ? 'bg-green-500' : ($is_rejected ? 'bg-red-500' : 'bg-yellow-500') ?>">
                        </div>

                        <div class="p-6 pr-8">
                            <div class="flex justify-between items-start mb-6">
                                <div class="flex gap-2">
                                    <span class="text-[10px] font-black px-3 py-1 rounded-full bg-slate-100 text-slate-500 tracking-wider">
                                        <?= $row['source'] ?>
                                    </span>
                                    <span class="text-[10px] font-black px-3 py-1 rounded-full bg-blue-50 text-blue-500 tracking-wider">
                                        <?= $row['type'] ?>
                                    </span>
                                </div>
                                <div class="flex items-center text-gray-300 gap-1">
                                    <i class="far fa-calendar-alt text-[10px]"></i>
                                    <span class="text-[10px] font-bold"><?= date('Y/m/d', strtotime($row['booking_date'])) ?></span>
                                </div>
                            </div>

                            <h4 class="font-black text-gray-800 text-xl mb-6 uppercase tracking-tight italic"><?= htmlspecialchars($row['full_name']) ?></h4>

                            <div class="flex items-center justify-between bg-gray-50 p-4 rounded-2xl">
                                <?php if ($is_accepted): ?>
                                    <div class="flex items-center gap-3 text-green-600">
                                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                                            <i class="fas fa-check text-sm"></i>
                                        </div>
                                        <span class="font-black text-sm"><?php echo $translations['Your request has been successfully accepted']; ?></span>
                                    </div>
                                <?php elseif ($is_rejected): ?>
                                    <div class="flex items-center gap-3 text-red-600">
                                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                                            <i class="fas fa-xmark text-sm"></i>
                                        </div>
                                        <span class="font-black text-sm"><?php echo $translations['Unfortunately, your request has been denied']; ?></span>
                                    </div>
                                <?php else: ?>
                                    <div class="flex items-center gap-3 text-yellow-600">
                                        <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center">
                                            <i class="fas fa-spinner fa-spin text-sm"></i>
                                        </div>
                                        <span class="font-black text-sm"><?php echo $translations['Your request is currently being processed']; ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if ($is_rejected && !empty($row['rejection_reason']) && $row['rejection_reason'] != 'NULL'): ?>
                                <div class="mt-4 p-5 bg-red-50/50 rounded-2xl border border-red-100">
                                    <div class="flex items-center gap-2 mb-2 text-red-700">
                                        <i class="fas fa-circle-info text-xs"></i>
                                        <span class="text-[10px] font-black uppercase"><?php echo $translations['Admin note']; ?></span>
                                    </div>
                                    <p class="text-sm font-bold text-red-800 leading-relaxed"><?= htmlspecialchars($row['rejection_reason']) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-16 bg-white rounded-[2.5rem] border-2 border-dashed border-gray-100">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-slash text-gray-200 text-2xl"></i>
                    </div>
                    <p class="text-gray-400 font-bold"><?php echo $translations['Sorry, no bookings found under this name']; ?></p>
                    <p class="text-gray-300 text-xs mt-1"><?php echo $translations['Make sure to enter the name correctly in the Latin alphabet']; ?></p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>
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