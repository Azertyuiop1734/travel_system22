<?php include "lang.php"; ?>
<?php
// 1. إعدادات قاعدة البيانات
include "db1.php";

// 2. معالجة الطلب
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'book') {
    header('Content-Type: application/json');

    try {
        // جمع البيانات الأساسية
        $full_name = strip_tags($_POST['full_name'] ?? '');
        $email     = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $phone     = strip_tags($_POST['phone'] ?? '');

        // 1. تجهيز معلومات الاتصال
        $contact_info = "Email: $email; Phone: $phone";

        // جمع البيانات الأخرى للوصف
        $passport    = strip_tags($_POST['passport_number'] ?? '');
        $nat         = strip_tags($_POST['nationality'] ?? '');
        $dep_city    = strip_tags($_POST['departure_city'] ?? '');
        $dest_city   = strip_tags($_POST['destination_city'] ?? '');
        $dep_date    = $_POST['departure_date'] ?? '';
        $trip_type   = $_POST['trip_type'] ?? '';
        $passengers  = $_POST['passengers_count'] ?? '1';
        $type        = 'flight';

        // --- التعديل الجديد: التحقق من الحقائب ---
        // بما أن الـ checkbox يرسل فقط إذا تم تحديده، نتحقق من وجوده
        $baggage = isset($_POST['baggage_required']) ? 'نعم (مطلوبة)' : 'لا (غير مطلوبة)';

        // 2. تجهيز عمود الوصف (desc) بدمج باقي التفاصيل
        $details = [
            "رقم الجواز: $passport",
            "الجنسية: $nat",
            "خط السير: من $dep_city إلى $dest_city",
            "تاريخ الرحلة: $dep_date",
            "نوع الرحلة: $trip_type",
            "عدد المسافرين: $passengers",
            "إضافة حقائب: $baggage", // إضافة السطر هنا
            "ملاحظات إضافية: " . strip_tags($_POST['notes'] ?? '')
        ];
        
        $desc = implode("; ", $details);

        // الاستعلام
        $sql = "INSERT INTO flights_trips_bookings (
                    full_name, 
                    contact_info, 
                    `desc`, 
                    `type`,
                    status
                ) VALUES (?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        
        $status = "قيد المعالجة";

        $stmt->execute([
            $full_name,
            $contact_info,
            $desc,
            $type,
            $status
        ]);

        echo json_encode(['status' => 'success', 'message' => 'تم حفظ الحجز بنجاح.']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'حدث خطأ أثناء الحفظ: ' . $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $translations['Flight ticket booking']; ?>| Sweet Travel</title>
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
            @apply w-full px-5 py-4 rounded-2xl border border-gray-200 outline-none transition-all bg-gray-50;
        }

        .input-style:focus {
            border-color: #48D1CC;
            box-shadow: 0 0 0 4px rgba(72, 209, 204, 0.1);
            background-color: white;
        }

        .section-card {
            @apply bg-white p-6 md:p-10 rounded-[2.5rem] shadow-sm border border-gray-100 mb-8;
        }
    </style>
     <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
            <a href="trips_booking.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Request status']; ?></a>

            
            <a href="flight_bookings.php" class="nav-link-effect nav-link-effect-active px-4 py-2 transition text-[#48D1CC]"><?php echo $translations['Flight ticket booking']; ?></a>
            <a href="trips.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Organized trips']; ?></a>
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

            <a href="trips.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide"> <?php echo $translations['Organized trips']; ?></span>
            </a>
             <a href="f3.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide"> <?php echo $translations['Create a trip']; ?></span>
            </a>
          
            <a href="flight_bookings.php" class="flex items-center space-x-4 p-4 rounded-2xl bg-[#48D1CC] text-white shadow-xl shadow-[#48D1CC]/30 transition-all">
                <span class="font-bold text-sm uppercase tracking-wide">  <?php echo $translations['Flight ticket booking']; ?></span>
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
    <header class="relative bg-gradient-to-br from-[#48D1CC] to-[#36b5b1] pt-16 pb-28 px-6 rounded-b-[4rem] shadow-xl text-center">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-5xl font-black text-white mb-4" ><?php echo $translations['Flight booking portal']; ?></h1>
            <p class="text-white/90 text-lg font-medium"><?php echo $translations['Your first step to']; ?><span class="text-[#FFA500]"><?php echo $translations['Adventure']; ?></span><?php echo $translations['Unforgettable']; ?> </p>
        </div> 
    </header>

    <main class="max-w-4xl mx-auto -mt-20 px-4 relative z-20">
 
        <?php if (isset($db_error)): ?>
            <div class="bg-red-100 border-r-4 border-red-500 text-red-700 p-4 mb-6 rounded-xl" role="alert">
                <p class="font-bold"><?php echo $translations['System error']; ?></p>
                <p><?php echo $db_error; ?></p>
            </div>
        <?php endif; ?>

        <form id="bookingForm" class="space-y-8">
            <input type="hidden" name="action" value="book">

            <div class="section-card group">
                <h3 class="text-xl font-bold text-gray-800 mb-8 flex items-center gap-4">
                    <div class="w-12 h-12 bg-[#FFA500] rounded-2xl flex items-center justify-center text-white shadow-lg shadow-orange-100 transition-transform group-hover:scale-110">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="flex flex-col">
                        <span><?php echo $translations['Traveler’s personal information']; ?></span>
                        <span class="text-xs text-gray-400 font-normal"><?php echo $translations['Please make sure the name matches the passport.']; ?></span>
                    </div>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-2 block"> <?php echo $translations['Full name as on the card']; ?></label>
                        <div class="relative">
                            <input type="text" name="full_name" required placeholder="الاسم الكامل بالاتينية" class="input-style pr-12">
                            <i class="fas fa-signature absolute right-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-2 block"><?php echo $translations['Email address']; ?></label>
                        <div class="relative">
                            <input type="email" name="email" required placeholder="mail@example.com" class="input-style pr-12">
                            <i class="fas fa-envelope absolute right-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-2 block"><?php echo $translations['Phone number']; ?></label>
                        <div class="relative">
                            <input type="tel" name="phone" required placeholder="05XXXXXXXX" class="input-style text-left pl-4 pr-12" dir="ltr">
                            <i class="fas fa-phone absolute right-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-2 block" ><?php echo $translations['Passport number']; ?></label>
                        <div class="relative">
                            <input type="text" name="passport_number" placeholder="Passport No." class="input-style pr-12">
                            <i class="fas fa-passport absolute right-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-2 block"><?php echo $translations['Nationality']; ?></label>
                        <div class="relative">
                            <input type="text" name="nationality" placeholder="الجزائرية" class="input-style pr-12">
                            <i class="fas fa-globe absolute right-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-2 block"><?php echo $translations['Date of birth']; ?></label>
                        <div class="relative">
                            <input type="date" name="date_of_birth" class="input-style pr-12 text-gray-500">
                            <i class="fas fa-calendar-alt absolute right-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-card group">
                <h3 class="text-xl font-bold text-gray-800 mb-8 flex items-center gap-4">
                    <div class="w-12 h-12 bg-[#48D1CC] rounded-2xl flex items-center justify-center text-white shadow-lg shadow-[#48D1CC]/20 transition-transform group-hover:scale-110">
                        <i class="fas fa-route"></i>
                    </div>
                    <div class="flex flex-col">
                        <span><?php echo $translations['Trip and destination details']; ?></span>
                        <span class="text-xs text-gray-400 font-normal"><?php echo $translations['Set your trip itinerary and departure date']; ?></span>
                    </div>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-2 block"><?php echo $translations['Departure city']; ?>

                        </label>
                        <div class="relative">
                            <input type="text" name="departure_city" required placeholder="من أين؟" class="input-style pr-12">
                            <i class="fas fa-plane-departure absolute right-4 top-1/2 -translate-y-1/2 text-[#48D1CC]"></i>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-2 block"><?php echo $translations['Arrival city']; ?></label>
                        <div class="relative">
                            <input type="text" name="destination_city" required placeholder="إلى أين؟" class="input-style pr-12">
                            <i class="fas fa-plane-arrival absolute right-4 top-1/2 -translate-y-1/2 text-orange-400"></i>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-2 block"><?php echo $translations['Departure date']; ?></label>
                        <div class="relative">
                            <input type="date" name="departure_date" required class="input-style pr-12 text-gray-500">
                            <i class="fas fa-calendar-day absolute right-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                        </div>
                    </div>

                    <div id="returnDateDiv" class="space-y-2 transition-all duration-500">
                        <label class="text-sm font-black text-slate-700 ml-2 block"><?php echo $translations['Return date']; ?></label>
                        <div class="relative">
                            <input type="date" name="return_date" class="input-style pr-12 text-gray-500">
                            <i class="fas fa-calendar-check absolute right-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10 p-6 bg-slate-50 rounded-[2rem] border border-slate-100">
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-500 mr-2"><?php echo $translations['Trip type']; ?></label>
                        <div class="relative">
                            <select name="trip_type" id="tripType" class="input-style appearance-none bg-white pr-4">
                                <option value="ذهاب وعودة">🔄 <?php echo $translations['Round trip']; ?></option>
                                <option value="ذهاب فقط">🛫 <?php echo $translations['One-way']; ?></option>
                            </select>
                            <i class="fas fa-chevron-down absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-500 mr-2"><?php echo $translations['Class']; ?></label>
                        <div class="relative">
                            <select name="travel_class" class="input-style appearance-none bg-white pr-4">
                                <option value="اقتصادي">🎫 <?php echo $translations['Economy class']; ?></option>
                                <option value="رجال أعمال">💼 <?php echo $translations['Business class']; ?></option>
                                <option value="أولى">👑 <?php echo $translations['First class']; ?></option>
                            </select>
                            <i class="fas fa-chevron-down absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-500 mr-2"><?php echo $translations['Number of passengers']; ?></label>
                        <div class="relative">
                            <input type="number" name="passengers_count" min="1" value="1" class="input-style bg-white pr-12">
                            <i class="fas fa-users absolute right-4 top-1/2 -translate-y-1/2 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <div class="space-y-6">
                    <label class="relative flex items-center gap-4 p-5 bg-white border-2 border-slate-100 rounded-3xl cursor-pointer transition-all hover:border-orange-200 hover:bg-orange-50/30 group">
                        <div class="relative flex items-center justify-center">
                            <input type="checkbox" name="baggage_required" id="baggage" checked class="peer sr-only">
                            <div class="w-7 h-7 border-2 border-slate-200 rounded-lg peer-checked:bg-[#FFA500] peer-checked:border-[#FFA500] transition-all"></div>
                            <i class="fas fa-check absolute text-white text-xs opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-slate-800 font-bold"><?php echo $translations['Add checked baggage']; ?></span>
                          
                        </div>
                        <i class="fas fa-suitcase-rolling ml-auto text-slate-200 group-hover:text-orange-200 text-2xl transition-colors"></i>
                    </label>

                    <div class="space-y-2">
                        <label class="text-sm font-black text-slate-700 ml-2 block"><?php echo $translations['Notes or special requests']; ?></label>
                        <textarea name="notes" rows="3" placeholder="مثلاً: وجبة خاصة، مقعد بجانب النافذة..." class="input-style resize-none"></textarea>
                    </div>
                </div>
            </div>

            <div class="max-w-md mx-auto pt-4">
                <button type="submit" class="group w-full bg-[#48D1CC] hover:bg-[#3bb9b5] text-white font-black py-6 rounded-[2rem] text-xl shadow-2xl shadow-[#48D1CC]/40 transition-all hover:scale-[1.02] active:scale-95 border-b-8 border-[#36b5b1] flex items-center justify-center gap-4">
                    <span><?php echo $translations['Booking confirmation']; ?></span>
                    <i class="fas fa-paper-plane transition-transform group-hover:translate-x-[-10px] group-hover:translate-y-[-5px]"></i>
                </button>
                <p class="text-center text-gray-400 text-xs mt-6"><?php echo $translations['By clicking “Confirm”, you agree to the processing of your data for booking purposes.']; ?> </p>
            </div>
        </form>
    </main>

    <script>
        // التفاعل مع نوع الرحلة (إخفاء/إظهار تاريخ العودة)
        const tripType = document.getElementById('tripType');
        const returnDiv = document.getElementById('returnDateDiv');

        tripType.addEventListener('change', function() {
            if (this.value === 'ذهاب فقط') {
                returnDiv.style.opacity = '0.3';
                returnDiv.style.pointerEvents = 'none';
            } else {
                returnDiv.style.opacity = '1';
                returnDiv.style.pointerEvents = 'auto';
            }
        });

        // إرسال النموذج عبر AJAX
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'جاري تسجيل طلبك...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const formData = new FormData(this);

            fetch('', { // الإرسال لنفس الصفحة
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
                            document.getElementById('bookingForm').reset();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'فشل الإرسال',
                            text: data.message,
                            confirmButtonColor: '#FFA500'
                        });
                    }
                })
                .catch(err => {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ تقني',
                        text: 'يرجى التأكد من إعدادات قاعدة البيانات.'
                    });
                });
        });
    </script>
</body>

</html>