<?php 
include "lang.php"; // نفترض أن هذا الملف يحتوي على متغير $lang بقيمة 'ar' أو 'fr' أو 'en'
include 'db.php';

// التأكد من وجود لغة افتراضية في حال لم تكن معرفة
$current_lang = isset($lang) ? $lang : 'ar';

// التحقق من أن اللغة المدعومة لتجنب أخطاء SQL Injection في أسماء الأعمدة
$allowed_langs = ['ar', 'fr', 'en'];
if (!in_array($current_lang, $allowed_langs)) {
    $current_lang = 'ar';
}

if (isset($_GET['ajax_country_id'])) {
    ob_clean();
    header('Content-Type: application/json; charset=utf-8');

    $country_id = (int)$_GET['ajax_country_id'];

    // 1. البحث عن الخدمة
    $stmt = $conn->prepare("SELECT id FROM services WHERE destination_id = ? AND type = 'طلب فيزة' LIMIT 1");
    $stmt->bind_param("i", $country_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $service = $result->fetch_assoc();

    if ($service) {
        $service_id = $service['id'];

        // 2. جلب الوثائق المطلوبة بناءً على اللغة المحددة
        // نستخدم أسماء الأعمدة الجديدة document_name_ar و description_ar إلخ...
        $doc_name_col = "document_name_" . $current_lang;
        $doc_desc_col = "description_" . $current_lang;

        $docStmt = $conn->prepare("SELECT $doc_name_col AS document_name, $doc_desc_col AS description FROM required_documents WHERE service_id = ?");
        $docStmt->bind_param("i", $service_id);
        $docStmt->execute();
        $docResult = $docStmt->get_result();

        $documents = [];
        while ($row = $docResult->fetch_assoc()) {
            // نتحقق إذا كانت الترجمة فارغة، نرجع القيمة العربية كاحتياط (Fallback)
            if (empty($row['document_name']) && $current_lang !== 'ar') {
                // يمكنك هنا إضافة استعلام فرعي لجلب النسخة العربية إذا أردت
            }
            $documents[] = $row;
        }

        echo json_encode([
            'status' => 'success',
            'service_id' => $service_id,
            'documents' => $documents
        ], JSON_UNESCAPED_UNICODE);
    } else {
        // رسالة الخطأ يمكن ترجمتها أيضاً
        $error_msg = ($current_lang == 'fr') ? "Aucun service pour ce pays" : 
                     (($current_lang == 'en') ? "No service for this country" : "لا توجد خدمة لهذه الدولة");
        
        echo json_encode(['status' => 'error', 'message' => $error_msg]);
    }
    exit;
}

// جلب قائمة الدول للـ Dropdown (نفترض وجود أعمدة ترجمة للدول أيضاً)
// إذا كانت أسماء الدول مترجمة في جدول destinations:
$dest_name_col = "name_" . $current_lang; 
// ملاحظة: إذا لم تكن قد ترجمت جدول الدول بعد، استعمل "name" فقط
$query = "SELECT id, name FROM destinations ORDER BY name"; 

$result = $conn->query($query);
$countries = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $countries[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        /* تحسين مظهر القائمة لتناسب تصميمك الراقي */
        .select2-container--default .select2-selection--single {
            height: 64px !important;
            padding: 14px 20px !important;
            border-radius: 1rem !important;
            border: 2px solid #f1f5f9 !important;
            background-color: #f8fafc !important;
            font-weight: bold;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 60px !important;
            left: 20px !important;
            /* ليتناسب مع RTL */
            right: auto !important;
        }

        .select2-dropdown {
            border-radius: 1rem !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
            z-index: 9999;
        }

        .select2-search__field {
            border-radius: 0.5rem !important;
            padding: 8px !important;
            direction: rtl !important;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $translations['Visa requirements | Travel Agency']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        .travel-header {
            background: linear-gradient(#48D1CC, rgba(0, 255, 242, 0.95)), url('https://images.unsplash.com/photo-1436491865332-7a61a109c0f3?auto=format&fit=crop&q=80');
            background-size: cover;
            background-position: center;
            border-bottom-right-radius: 40px;
            border-bottom-left-radius: 40px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .doc-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .doc-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.1);
        }

        /* زر الحجز الثابت مع تأثير نبض */
        .mobile-sticky-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1.25rem;
            background: linear-gradient(to top, white 80%, rgba(255, 255, 255, 0));
            z-index: 100;
        }

        .pulse-effect {
            animation: pulse-blue 2s infinite;
        }

        @keyframes pulse-blue {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 251, 255, 0.7);
            }

            70% {
                box-shadow: 0 0 0 15px rgba(37, 99, 235, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade {
            animation: fadeIn 0.5s ease-out forwards;
        }
    </style>
     <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
               <html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
</head>

<body class="pb-36">

    <style>
        .btn-hover-effect {
            transition: all 0.3s ease;
        }

        .btn-hover-effect:hover {
            background-color: #48D1CC;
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
            background-color: #48D1CC;
            transition: width 0.3s ease;
        }

        .nav-link-effect:hover::after,
        .nav-link-effect-active::after {
            /* إضافة الخط السفلي للصفحة النشطة أيضاً */
            width: 100%;
        }

        .nav-link-effect:hover,
        .nav-link-effect-active {
            color: #48D1CC !important;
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

    <nav id="main-nav" class="backdrop-blur-md fixed w-full z-[60] top-0 text-white bg-black/20 border-b border-white/10 transition-all duration-300 h-20 flex items-center" >
        <div class="max-w-7xl mx-auto px-4 w-full flex items-center justify-between">

            <div class="flex items-center">
                <img src="Sweet.jpg" alt="الشعار" class="h-12 w-auto object-contain rounded-xl shadow-sm">
            </div>
            <div class="relative inline-block text-left" x-data="{ open: false }">
    
    <button @click="open = !open" @click.away="open = false" 
            class="flex items-center gap-1 px-2 py-2.5 bg-white border border-gray-200 rounded-2xl shadow-sm hover:border-[#48D1CC] transition-all duration-300 group">
        
        <div class="p-1.5 rounded-lg bg-[#48D1CC]/10 group-hover:bg-[#48D1CC]/20 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#48D1CC]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
            </svg>
        </div>

        <span class="text-sm font-bold text-gray-700">  
            <?php 
                echo $lang == 'ar' ? 'العربية' : ($lang == 'fr' ? 'Français' : 'English'); 
            ?>
        </span>

        <svg xmlns="http://www.w3.org/2000/svg" :class="{'rotate-180': open}" class="w-4 h-4 text-gray-400 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="transform opacity-0 translate-y-2 scale-95"
         x-transition:enter-end="transform opacity-100 translate-y-0 scale-100"
         class="absolute right-0 mt-3 w-52 origin-top-right bg-white border border-gray-100 rounded-2xl shadow-2xl z-50 overflow-hidden ring-1 ring-black ring-opacity-5">
        
        <div class="p-1.5 space-y-1">
            
            <?php 
            // مصفوفة اللغات لتسهيل التكرار ومنع تكرار الكود
            $languages = [
                'ar' => ['name' => 'العربية', 'flag' => '🇸🇦'],
                'en' => ['name' => 'English', 'flag' => '🇺🇸'],
                'fr' => ['name' => 'Français', 'flag' => '🇫🇷'],
            ];

            foreach ($languages as $code => $info): 
                // التحقق هل هذه هي اللغة الحالية؟
                $isActive = ($lang == $code);
            ?>
                <a href="?lang=<?php echo $code; ?>" 
                   class="flex items-center justify-between px-4 py-3 text-sm rounded-xl transition-all group 
                          <?php echo $isActive ? 'bg-[#48D1CC]/10 text-[#48D1CC] font-semibold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-[#48D1CC]'; ?>">
                    
                    <span class="flex items-center gap-3">
                        <span class="text-lg"><?php echo $info['flag']; ?></span> <?php echo $info['name']; ?>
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
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

            <div class="hidden lg:flex items-center h-full text-[11px] font-bold uppercase tracking-[0.15em]">
                <a href="index.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['home']; ?></a>
                <a href="consular_invitation.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Consular invitation request']; ?></a>

                <a href="order_visa.php" class="nav-link-effect nav-link-effect-active px-4 py-2 transition"> <?php echo $translations['Visa request']; ?></a>

                <a href="f3.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"> <?php echo $translations['Request status']; ?> </a>
                 <a href="flight_bookings.php" class="nav-link-effect px-4 py-2 transition "><?php echo $translations['Flight ticket booking']; ?></a>
                <a href="trips.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"> <?php echo $translations['Organized trips']; ?></a>
                <a href="trips_booking.php" class="nav-link-effect nav-link-effect px-4 py-2 transition">  <?php echo $translations['Create a trip']; ?> </a>
                <a href="contact.php" class="ml-6 bg-[#48D1CC] hover:bg-[#3ebbb9] px-6 py-2.5 rounded-full transition duration-300 shadow-lg shadow-[#48D1CC]/20 text-white"> <?php echo $translations['contact']; ?></a>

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

                <a href="order_visa.php" class="flex items-center space-x-4 p-4 rounded-2xl bg-[#48D1CC] text-white shadow-xl shadow-[#48D1CC]/30 transition-all">
                    <span class="font-bold text-sm uppercase tracking-wide"> <?php echo $translations['Visa request']; ?></span>
                </a>

                <a href="trips.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                    <span class="font-medium text-sm uppercase tracking-wide"> <?php echo $translations['Organized trips']; ?></span>
                </a>
<a href="flight_bookings.php" 
   class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-[#48D1CC] hover:text-white hover:shadow-lg hover:shadow-[#48D1CC]/20 transition-all duration-300 group">
    <span class="font-medium text-sm uppercase tracking-wide">  <?php echo $translations['Flight ticket booking']; ?> </span>
</a>
  <a href="trips_booking.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                    <span class="font-medium text-sm uppercase tracking-wide">  <?php echo $translations['Create a trip']; ?> </span>
                </a>
                <a href="f3.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                    <span class="font-medium text-sm uppercase tracking-wide"> <?php echo $translations['Request status']; ?> </span>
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

    <br>
    <header class="travel-header pt-16 pb-28 px-4 text-white text-center shadow-xl">
        <div class="max-w-6xl mx-auto">
            <div class="logo-container mb-6 inline-block">
                <img src="images/logo1.jpg" alt="Logo" class="h-24 md:h-32 rounded-3xl shadow-2xl border-4 border-white/30 object-cover">
            </div>
            <h1 class="text-3xl md:text-5xl font-bold mb-3 tracking-tight">  <?php echo $translations['Visa request']; ?></h1>
            <p class="text-white opacity-90 text-sm md:text-xl font-light"><?php echo $translations['Your digital gateway to simplify your travel procedures']; ?>ب</p>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 -mt-16">
        <div class="glass-card rounded-[2.5rem] shadow-2xl p-8 md:p-12 mb-10 relative z-20 border border-white">
    <div class="max-w-xl mx-auto">
        <label class="block text-slate-500 font-bold mb-4 text-center"><?php echo $translations['Where would you like to travel?']; ?></label>
        <div class="relative group">
            <select id="countrySelect" onchange="loadGridDocs(this.value)"
                class="select2 w-full bg-slate-50 border-2 border-slate-100 focus:border-orange-400 rounded-2xl py-5 px-8 text-lg outline-none appearance-none cursor-pointer text-slate-700 font-bold transition-all">
                <option value=""> <?php echo $translations['Search country']; ?></option>
                <?php foreach ($countries as $country): ?>
                    <option value="<?= $country['id'] ?>"><?= $country['name'] ?></option>
                <?php endforeach; ?>
            </select>
            
            <div class="absolute left-6 top-1/2 -translate-y-1/2 pointer-events-none text-orange-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

        <div id="resultsWrapper" class="hidden">
            <div class="flex items-center gap-3 mb-8 px-2 animate-fade">
                <span class="w-2.5 h-10 bg-orange-500 rounded-full shadow-lg shadow-orange-200"></span>
                <h2 class="text-2xl font-black text-slate-800 tracking-tight"><?php echo $translations['Documents required for the request']; ?></h2>
            </div>

            <div id="docsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            </div>

            <div id="stickyButtonContainer" class="mobile-sticky-footer md:relative md:bg-transparent md:p-0 md:mt-16 animate-fade">
                <div class="max-w-md mx-auto">
                    <a id="resBtn" href="#" class="pulse-effect w-full flex items-center justify-center gap-4 bg-orange-500 hover:bg-orange-600 text-white py-5 rounded-2xl font-black text-xl shadow-2xl transition-all hover:scale-[1.02] active:scale-95 border-b-4 border-orange-700">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                        </svg>
<?php echo $translations['Schedule an appointment']; ?>                    </a>
                </div>
            </div>
        </div>

        <div id="errorView" class="hidden animate-fade text-center py-20 bg-white rounded-[3rem] shadow-xl border border-slate-100 px-6">
            <div class="w-24 h-24 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-slate-800 mb-2"> <?php echo $translations['Service unavailable']; ?>  </h3>
            <p class="text-slate-500"><?php echo $translations['No data is currently available for this destination, please contact us by phone']; ?></p>
        </div>
    </main>

    <script>
        function loadGridDocs(cid) {
            const wrapper = document.getElementById('resultsWrapper');
            const grid = document.getElementById('docsGrid');
            const error = document.getElementById('errorView');
            const btn = document.getElementById('resBtn');

            if (!cid) {
                wrapper.classList.add('hidden');
                error.classList.add('hidden');
                return;
            }

            fetch(`?ajax_country_id=${cid}`)
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        grid.innerHTML = '';
                        data.documents.forEach((doc, index) => {
                            grid.innerHTML += `
                        <div class="doc-card bg-white p-7 rounded-[2rem] shadow-sm border border-slate-100 animate-fade flex flex-col relative overflow-hidden group" style="animation-delay: ${index * 70}ms">
                            <div class="absolute -right-4 -top-4 w-20 h-20 bg-orange-50/50 rounded-full transition-transform group-hover:scale-150"></div>
                            
                            <div class="relative z-10 flex items-center gap-4 mb-5">
                                <div class="flex-shrink-0 w-12 h-12 bg-orange-500 text-white rounded-2xl flex items-center justify-center font-black text-lg shadow-lg shadow-orange-200">
                                    ${index + 1}
                                </div>
                                <h4 class="font-bold text-slate-800 leading-tight">${doc.document_name}</h4>
                            </div>
                            <p class="relative z-10 text-slate-500 text-sm leading-relaxed flex-grow">
                                ${doc.description || 'هذا المستند إلزامي لإكمال ملفك القنصلي بشكل صحيح.'}
                            </p>
                        </div>
                    `;
                        });
                        btn.href = `reservation1.php?id=${data.service_id}`;
                        wrapper.classList.remove('hidden');
                        error.classList.add('hidden');
                        setTimeout(() => window.scrollBy({
                            top: 250,
                            behavior: 'smooth'
                        }), 150);
                    } else {
                        wrapper.classList.add('hidden');
                        error.classList.remove('hidden');
                    }
                });
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2({
                dir: "rtl",
                language: {
                    noResults: function() {
                        return "لا توجد نتائج مطابقة";
                    }
                },
                width: '100%'
            });

            // ربط حدث التغيير مع Select2 لأن onChange العادي قد لا يعمل أحياناً معها
            $('#countrySelect').on('select2:select', function(e) {
                loadGridDocs(e.params.data.id);
            });
        });
    </script>
</body>

</html>