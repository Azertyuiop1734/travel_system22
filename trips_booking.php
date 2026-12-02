<?php include "lang.php"; ?>
<?php
include "db1.php";

// 2. معالجة الطلب (POST) لرحلات السياحة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'tour_book') {
    header('Content-Type: application/json');

    try {
        // تنظيف البيانات
        $full_name = strip_tags($_POST['full_name'] ?? '');
        $email     = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $phone     = strip_tags($_POST['phone'] ?? '');

        // 1. تجهيز معلومات الاتصال
        $contact_info = "Email: $email; Phone: $phone";

        // تجهيز المتغيرات الأخرى
        $country      = strip_tags($_POST['country'] ?? '');
        $city         = strip_tags($_POST['city'] ?? '');
        $duration     = $_POST['duration_days'] ?? '';
        $tour_type    = $_POST['tour_type'] ?? '';
        $adults       = $_POST['adults'] ?? 1;
        $children     = $_POST['children'] ?? 0;
        $return_date  = $_POST['return_date'] ?? 'N/A';
        $travel_date  = $_POST['travel_date'] ?? 'N/A';
        
        $hotel     = isset($_POST['hotel_required']) ? 'Yes' : 'No';
        $transport = isset($_POST['transport_required']) ? 'Yes' : 'No';
        
        // القيمة الجديدة للعمود 'نوع'
        $type = 'trip'; 

        // 2. تجهيز عمود الوصف (desc)
        $details = [
            " الوجهة : $country, $city",
            " المدة: $duration ايام",
            "نوع الرحلة: $tour_type",
            "تاريخ الانطلاق: $travel_date",
            "تاريخ  الانطلاق: $return_date",
          "المجموعة: بالغين ($adults)، أطفال ($children)",
"الخدمات: فندق ($hotel)، مواصلات ($transport)",
"ملاحظات: " . strip_tags($_POST['notes'] ?? 'لا يوجد')
        ];
        $desc = implode("; ", $details);

        // الاستعلام (تم تصحيح علامات الاقتباس للعمود type)
        $sql = "INSERT INTO flights_trips_bookings (
                    full_name, 
                    contact_info, 
                    `desc`, 
                    `type`, 
                    status
                ) VALUES (?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        
        $status = "قيد المعالجة";

        // الترتيب الصحيح للمتغيرات ليتوافق مع علامات الاستفهام (?)
        $stmt->execute([
            $full_name,    // ? الأول
            $contact_info, // ? الثاني
            $desc,         // ? الثالث
            $type,         // ? الرابع (type)
            $status        // ? الخامس (status)
        ]);

        echo json_encode(['status' => 'success', 'message' => 'تم تسجيل طلب رحلتك السياحية في الأرشيف بنجاح!']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'خطأ: ' . $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr" >

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $translations['Tourist trip booking']; ?>| Sweet Travel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8fafc;
        }

        .input-style {
            @apply w-full px-5 py-4 rounded-2xl border border-gray-100 outline-none transition-all bg-gray-50 focus:bg-white focus:border-[#48D1CC] focus:ring-4 focus:ring-[#48D1CC]/10;
        }

        .section-card {
            @apply bg-white p-6 md:p-10 rounded-[2.5rem] shadow-sm border border-gray-100 mb-8 transition-all hover:shadow-md;
        }

        .checkbox-card {
            @apply relative flex items-center gap-3 p-4 bg-gray-50 border border-gray-100 rounded-2xl cursor-pointer transition-all hover:border-[#48D1CC];
        }
    </style>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
               <html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">

<style>
    [x-cloak] { display: none !important; }
</style>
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
            <a href="f3.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Request status']; ?></a>

            
            <a href="flight_bookings.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Flight ticket booking']; ?></a>
            <a href="trips.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Organized trips']; ?></a>
            <a href="trips_booking.php" class="nav-link-effect nav-link-effect-active px-4 py-2 transition text-[#48D1CC]"><?php echo $translations['Create a trip']; ?></a>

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
             <a href="trips_booking.php" class="flex items-center space-x-4 p-4 rounded-2xl bg-[#48D1CC] text-white shadow-xl shadow-[#48D1CC]/30 transition-all">
                <span class="font-bold text-sm uppercase tracking-wide"> <?php echo $translations['Create a trip']; ?></span>
            </a>
          
            <a href="flight_bookings.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide">  <?php echo $translations['Flight ticket booking']; ?></span>
            </a>
  <a href="f3.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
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
    </style><br><br><br>
    <header class="relative bg-gradient-to-br from-[#48D1CC] to-[#2ca5a1] pt-16 pb-32 px-6 rounded-b-[4rem] shadow-xl text-center overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
            <i class="fas fa-map-marked-alt text-[20rem] absolute -right-20 -top-10 rotate-12"></i>
        </div>
        <div class="max-w-4xl mx-auto relative z-10">
            <h1 class="text-4xl md:text-5xl font-black text-white mb-4 italic"> <?php echo $translations['Design your perfect trip']; ?></h1>
            <p class="text-white/90 text-lg"><?php echo $translations['Choose your destination, and let us take care of the rest.']; ?><span class="text-[#FFA500] font-bold"> <?php echo $translations['Details']; ?></span></p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto -mt-20 px-4 relative z-20">
        <form id="tourBookingForm" class="space-y-8" method="POST">
    <input type="hidden" name="action" value="tour_book">

    <div class="section-card group border-r-4 border-[#FFA500] bg-white p-6 rounded-2xl shadow-sm">
        <h3 class="text-xl font-bold text-gray-800 mb-8 flex items-center gap-4">
            <div class="w-12 h-12 bg-[#FFA500] rounded-2xl flex items-center justify-center text-white shadow-lg">
                <i class="fas fa-id-card"></i>
            </div>
            <div class="flex flex-col">
                <span><?php echo $translations['Personal information']; ?></span>
                <span class="text-[10px] text-gray-400 font-normal uppercase"><?php echo $translations['Customer Identity']; ?></span>
            </div>
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="text-xs font-black text-slate-600 mr-2 block"><?php echo $translations['Full name']; ?></label>
                <div class="relative">
                   <input type="text" 
       name="full_name" 
       required 
       placeholder="<?= $translations["Full name placeholder"] ?? "مثلاً: محمد علي" ?>" 
       class="input-style pr-12 w-full border p-3 rounded-xl focus:ring-2 focus:ring-orange-400 outline-none">
                    <i class="fas fa-user absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none"></i>
                </div>
            </div>
            <div class="space-y-2">
                <label class="text-xs font-black text-slate-600 mr-2 block"><?php echo $translations['Email address']; ?></label>
                <div class="relative">
                    <input type="email" name="email" required placeholder="mail@example.com" class="input-style pr-12 w-full border p-3 rounded-xl focus:ring-2 focus:ring-orange-400 outline-none">
                    <i class="fas fa-envelope absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none"></i>
                </div>
            </div>
            <div class="space-y-2">
                <label class="text-xs font-black text-slate-600 mr-2 block"><?php echo $translations['Phone number']; ?></label>
                <div class="relative">
                    <input type="tel" name="phone" required placeholder="05XXXXXXXX" class="input-style pr-12 w-full border p-3 rounded-xl focus:ring-2 focus:ring-orange-400 outline-none text-left" dir="ltr">
                    <i class="fas fa-phone absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="section-card group border-r-4 border-[#48D1CC] bg-white p-6 rounded-2xl shadow-sm">
        <h3 class="text-xl font-bold text-gray-800 mb-8 flex items-center gap-4">
            <div class="w-12 h-12 bg-[#48D1CC] rounded-2xl flex items-center justify-center text-white shadow-lg">
                <i class="fas fa-map-marked-alt"></i>
            </div>
            <div class="flex flex-col">
                <span><<?php echo $translations['Destination and travel dates']; ?>/span>
               
            </div>
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label class="text-xs font-black text-slate-600 mr-2 block"><?php echo $translations['Country']; ?></label>
                <div class="relative">
                    <input type="text" name="country" required placeholder="For example: Turkiye..." class="input-style pr-12 w-full border p-3 rounded-xl outline-none">
                    <i class="fas fa-globe-americas absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none"></i>
                </div>
            </div>
            <div class="space-y-2">
                <label class="text-xs font-black text-slate-600 mr-2 block"><?php echo $translations['City / Region']; ?></label>
                <div class="relative">
                    <input type="text" name="city" required placeholder="For example: Istanbul..." class="input-style pr-12 w-full border p-3 rounded-xl outline-none">
                    <i class="fas fa-city absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 pointer-events-none"></i>
                </div>
            </div>
            
       <div class="relative z-10 grid grid-cols-2 gap-4 md:col-span-2 bg-slate-50 p-4 rounded-3xl border border-dashed border-slate-200">
    
    <div class="space-y-2">
        <label class="text-[11px] font-bold text-[#48D1CC] mr-2 block"><?php echo $translations['Travel date']; ?></label>
        <div class="relative">
            <input type="date" 
                   name="travel_date" 
                   required 
                   class="w-full p-3 rounded-xl border border-slate-100 bg-white shadow-sm focus:ring-2 focus:ring-[#48D1CC] outline-none cursor-pointer text-slate-700 relative z-20">
        </div>
    </div>

    <div class="space-y-2">
        <label class="text-[11px] font-bold text-slate-400 mr-2 block"><?php echo $translations['Return date (optional)']; ?></label>
        <div class="relative">
            <input type="date" 
                   name="return_date" 
                   class="w-full p-3 rounded-xl border border-slate-100 bg-white shadow-sm focus:ring-2 focus:ring-slate-300 outline-none cursor-pointer text-slate-700 relative z-20">
        </div>
    </div>

</div>
        </div>
    </div>

    <div class="max-w-md mx-auto pt-4">
        <button type="submit" class="w-full bg-[#FFA500] hover:bg-[#ff9500] text-white font-black py-4 rounded-full text-xl shadow-xl transition-all active:scale-95">
            <?php echo $translations['Submit the travel request']; ?>
        </button>
    </div>
</form>

        <style>
            /* تحسينات إضافية للـ CSS */
            .input-style:focus+i {
                color: #48D1CC !important;
            }

            .section-card {
                transition: all 0.3s ease;
            }

            .section-card:hover {
                transform: translateY(-2px);
            }

            /* تحسين شكل التواريخ في المتصفحات */
            input[type="date"]::-webkit-calendar-picker-indicator {
                background: transparent;
                bottom: 0;
                color: transparent;
                cursor: pointer;
                height: auto;
                left: 0;
                position: absolute;
                right: 0;
                top: 0;
                width: auto;
            }
        </style>
    </main>

    <script>
        document.getElementById('tourBookingForm').addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'جاري إرسال طلبك...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const formData = new FormData(this);

            fetch('', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'تم بنجاح!',
                            text: data.message,
                            confirmButtonColor: '#48D1CC',
                            customClass: {
                                popup: 'rounded-[2.5rem]'
                            }
                        }).then(() => {
                            document.getElementById('tourBookingForm').reset();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: data.message
                        });
                    }
                })
                .catch(err => {
                    Swal.fire({
                        icon: 'error',
                        title: 'فشل الاتصال',
                        text: 'تأكد من إعدادات قاعدة البيانات في ملف PHP'
                    });
                });
        });
    </script>
</body>

</html>