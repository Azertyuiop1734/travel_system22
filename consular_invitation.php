<?php include "lang.php"; ?>
<?php 
$current_dir = ($lang == 'ar') ? 'rtl' : 'ltr';
?>
<?php
include "db.php";
if ($conn->connect_error) {
    die("اتصال قاعدة البيانات فشل: " . $conn->connect_error);
}

$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $country = $_POST['country'] ?? '';
    $city = $_POST['city'] ?? '';
    $arrival_date = $_POST['arrival_date'] ?? '';
    $departure_date = $_POST['departure_date'] ?? '';
    $notes = $_POST['notes'] ?? '';
    $accommodation_type = $_POST['accommodation_type'] ?? '';
    $invitation_type = $_POST['invitation_type'] ?? '';
    $accommodation_address = $_POST['accommodation_address'] ?? '';
    $hotel_name = $_POST['hotel_name'] ?? 'غير موجود';

    $desc = "الوجهة: $country ; المدينة: $city ; وصول: $arrival_date ; مغادرة: $departure_date ; ملاحظات: $notes ; نوع الدعوة:$invitation_type ; نوع الاقامة :$accommodation_type ; العنوان : $accommodation_address ; اسم الفندق :$hotel_name";

    // 2. معالجة رفع الملفات المتعددة
    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_paths = [];
    if (isset($_FILES['files']) && !empty($_FILES['files']['name'][0])) {
        foreach ($_FILES['files']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['files']['error'][$key] === UPLOAD_ERR_OK) {
                $file_extension = pathinfo($_FILES['files']['name'][$key], PATHINFO_EXTENSION);
                $new_file_name = time() . "_" . uniqid() . "." . $file_extension;
                $target_file = $upload_dir . $new_file_name;

                if (move_uploaded_file($tmp_name, $target_file)) {
                    $file_paths[] = $target_file;
                }
            }
        }
    }

    $files_text = implode(";", $file_paths);

    // 3. إدخال البيانات
    $sql = "INSERT INTO bookings (full_name, phone, email, files, `desc`) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $full_name, $phone, $email, $files_text, $desc);

    if ($stmt->execute()) {
        $status = "success";
    } else {
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $current_dir; ?>">

<head>
    <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $translations['Consular invitation request']; ?>| Sweet Travel</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');

        body {
            font-family: 'Cairo', sans-serif;
            background: #f8fafc;
            text-align: <?php echo ($lang == 'ar') ? 'right' : 'left'; ?>;
        }

        .bg-main-gradient {
            background: linear-gradient(135deg, #48D1CC 0%, #20b2aa 100%);
        }

        .text-turquoise {
            color: #48D1CC;
        }

        .btn-orange {
            background: #FFA500;
            transition: all 0.4s ease;
        }

        .btn-orange:hover {
            background: #FF8C00;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 165, 0, 0.3);
        }

        .input-style {
            border: 2px solid #f1f5f9;
            background: #f8fafc;
            transition: all 0.3s ease;
        }

        .input-style:focus {
            border-color: #48D1CC;
            background: #fff;
            outline: none;
            text-align: start;
        }
input, select, textarea { text-align: start !important; }
        .header-curve {
            clip-path: ellipse(150% 100% at 50% 0%);
            height: 300px;
        }
    </style>
    
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
               <html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">

</head>

<body class="antialiased">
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

        .nav-link-effect:hover::after {
            width: 100%;
        }

        .nav-link-effect:hover {
            color: #48D1CC;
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

        .nav-link-effect-active {
            color: #48D1CC;
        }
    </style>
    <nav id="main-nav" class="backdrop-blur-md fixed w-full z-[60] top-0 text-white bg-black/20 border-b border-white/10 transition-all duration-300 h-20 flex items-center">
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

            <div class="hidden lg:flex items-center h-full text-[11px] font-bold uppercase tracking-[0.15em]">
                <a href="index.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['home']; ?></a>
                <a href="consular_invitation.php" class="nav-link-effect px-4 py-2 transition text-[#48D1CC]"><?php echo $translations['Consular invitation request']; ?></a>
                <a href="order_visa.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Visa request']; ?></a>
                <a href="f3.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Request status']; ?></a>
               <a href="flight_bookings.php" class="nav-link-effect px-4 py-2 transition "> <?php echo $translations['Flight ticket booking']; ?></a>
               <a href="trips_booking.php" class="nav-link-effect nav-link-effect px-4 py-2 transition"><?php echo $translations['Create a trip']; ?></a>
                <a href="trips.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]"><?php echo $translations['Organized trips']; ?></a>
                <a href="contact.php" class="ml-6 bg-[#48D1CC] hover:bg-[#3ebbb9] px-6 py-2.5 rounded-full transition duration-300 shadow-lg shadow-[#48D1CC]/20"> <?php echo $translations['contact']; ?></a>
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

            <div class="flex-grow overflow-y-auto overflow-x-hidden px-4 py-8 space-y-3 custom-scrollbar">

                <a href="index.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                    <span class="font-medium text-sm uppercase tracking-wide"><?php echo $translations['home']; ?></span>
                </a>

                <a href="consular_invitation.php" class="flex items-center space-x-4 p-4 rounded-2xl bg-[#48D1CC] text-white shadow-xl shadow-[#48D1CC]/30 transition-all">
                    <span class="font-bold text-sm uppercase tracking-wide"><?php echo $translations['Consular invitation request']; ?></span>
                </a>

                <a href="order_visa.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                    <span class="font-medium text-sm uppercase tracking-wide"><?php echo $translations['Visa request']; ?></span>
                </a>

                <a href="trips.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                    <span class="font-medium text-sm uppercase tracking-wide"><?php echo $translations['Organized trips']; ?></span>
                </a>
<a href="flight_bookings.php" 
   class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-[#48D1CC] hover:text-white hover:shadow-lg hover:shadow-[#48D1CC]/20 transition-all duration-300 group">
    <span class="font-medium text-sm uppercase tracking-wide">   <?php echo $translations['Flight ticket booking']; ?></span>
</a>
   <a href="trips_booking.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                    <span class="font-medium text-sm uppercase tracking-wide">  <?php echo $translations['Create a trip']; ?> </span>
                </a>
                <a href="f3.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                    <span class="font-medium text-sm uppercase tracking-wide">  <?php echo $translations['Request status']; ?></span>
                </a>
            </div>

            <div class="p-6 bg-black/20 border-t border-white/10">
                <a href="contact.php" class="w-full bg-gradient-to-r from-[#48D1CC] to-[#3ebbb9] text-white font-bold py-4 rounded-2xl flex items-center justify-center gap-3 shadow-lg active:scale-95 transition-all">
                    <i class="fa-solid fa-comment-dots"></i>  <?php echo $translations['contact']; ?>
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
    </script><br><br>
    <div class="header-curve bg-main-gradient w-full flex flex-col items-center justify-center text-white text-center shadow-lg px-4">
        <div class="animate__animated animate__fadeInDown">
            <img src="images/logo1.jpg" alt="Logo" class="h-24 w-24 rounded-full border-4 border-white mb-4 mx-auto">
        </div>
        <h1 class="text-3xl font-black mb-2">  <?php echo $translations['Submit an invitation request']; ?></h1>
        <p class="text-white/90 text-sm">  <?php echo $translations['Add your details and passport photos with just one click.']; ?></p>
    </div>

    <div class="max-w-3xl mx-auto px-4 -mt-16 pb-20 relative z-20">
        <form method="POST" enctype="multipart/form-data" id="mainForm" class="bg-white p-6 md:p-10 rounded-[2.5rem] shadow-2xl border border-white/50 animate__animated animate__fadeInUp">

          <div class="mb-8">
    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-user text-turquoise"></i> 
        <?php echo $translations['Personal Information'] ?? 'البيانات الشخصية'; ?>
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <input type="text" name="full_name" 
               placeholder="<?= $translations['Full Name placeholder'] ?? 'الاسم بالكامل' ?>" 
               class="input-style p-4 rounded-2xl w-full" required>
        
        <input type="tel" name="phone" 
               placeholder="<?= $translations['Phone placeholder'] ?? 'رقم الهاتف' ?>" 
               class="input-style p-4 rounded-2xl w-full" required>
        
        <input type="email" name="email" 
               placeholder="<?= $translations['Email placeholder'] ?? 'البريد الإلكتروني' ?>" 
               class="input-style md:col-span-2 p-4 rounded-2xl w-full" required>
    </div>
</div>

            <div class="mb-10">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa- suitcase-rolling text-[#FFA500]"></i> <?php echo $translations['Trip and invitation details']; ?>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-600 mr-2"><?php echo $translations['Destination country']; ?> </label>
                        <input type="text" name="country" placeholder="" class="input-style p-4 rounded-2xl w-full">
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-600 mr-2"><?php echo $translations['City']; ?> </label>
                        <input type="text" name="city" placeholder=" " class="input-style p-4 rounded-2xl w-full">
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-600 mr-2"> <?php echo $translations['Arrival date']; ?></label>
                        <input type="date" name="arrival_date" class="input-style p-4 rounded-2xl w-full text-gray-500">
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-600 mr-2"> <?php echo $translations['Departure date']; ?></label>
                        <input type="date" name="departure_date" class="input-style p-4 rounded-2xl w-full text-gray-500">
                    </div>

                    <div class="md:col-span-2 space-y-2">
                        <label class="text-sm font-bold text-gray-600 mr-2">   <?php echo $translations['Consular invitation type']; ?></label>
                        <select name="invitation_type" required class="input-style p-4 rounded-2xl w-full appearance-none">
                            <option value="" disabled selected>-- <?php echo $translations['Select invitation type']; ?>--</option>
                            <option value="دعوة سياحية"> <?php echo $translations['Tourist invitation']; ?></option>
                            <option value="دعوة أعمال"> <?php echo $translations['Business invitation']; ?></option>
                            <option value="دعوة معرض أو مؤتمر"> <?php echo $translations['Exhibition or conference invitation']; ?></option>
                            <option value="دعوة علاج"> <?php echo $translations['Medical invitation']; ?></option>
                            <option value="دعوة زيارة عائلية"><?php echo $translations['Family visit invitation']; ?></option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-10 bg-gray-50 p-6 rounded-[2rem] border border-dashed border-gray-200">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <i class="fas fa-hotel text-turquoise"></i> 
                <?php echo $translations['Stay details']; ?>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-600 mr-2"> <?php echo $translations['Accommodation type']; ?></label>
                        <select id="accommodation_type" name="accommodation_type" class="input-style p-4 rounded-2xl w-full">
                            <option value="" disabled selected>--<?php echo $translations['Select accommodation type']; ?>--</option>
                            <option value="فندق"><?php echo $translations['Hotel']; ?></option>

                            <option value="حجز عن طريق الشركة"><?php echo $translations['Booking through the agency']; ?></option>
                            <option value="شقة"><?php echo $translations['Apartment']; ?></option>
                            <option value="دعوة من شخص"><?php echo $translations['Personal invitation']; ?>  </option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-600 mr-2"><?php echo $translations['Detailed accommodation address']; ?> </label>
                        <input type="text" name="accommodation_address"  class="input-style p-4 rounded-2xl w-full">
                    </div>

                    <div id="hotel_name_div" class="hidden md:col-span-2 space-y-2 animate__animated animate__fadeIn">
                        <label class="text-sm font-bold text-gray-600 mr-2"><?php echo $translations['Hotel name']; ?> </label>
                        <input type="text" name="hotel_name" placeholder="يرجى كتابة اسم الفندق المحجوز" class="input-style p-4 rounded-2xl w-full border-turquoise">
                    </div>
                </div>
            </div>

            <script>
                // جافاسكربت الخاص بإظهار وإخفاء حقل الفندق
                document.getElementById("accommodation_type").addEventListener("change", function() {
                    let hotelDiv = document.getElementById("hotel_name_div");
                    if (this.value === "فندق") {
                        hotelDiv.classList.remove("hidden");
                    } else {
                        hotelDiv.classList.add("hidden");
                    }
                });
            </script>

            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-images text-red-500"></i> <?php echo $translations['Proof documents']; ?>
                </h3>

                <div onclick="document.getElementById('temp_file').click()" class="border-2 border-dashed border-turquoise/40 bg-turquoise/5 rounded-2xl p-6 text-center cursor-pointer hover:bg-turquoise/10 transition-all group mb-4">
                    <i class="fas fa-camera text-2xl text-turquoise group-hover:scale-110 transition-transform"></i>
                    <p class="font-bold text-gray-700 mt-2"> <?php echo $translations['Click here to add an image']; ?></p>
                    <input type="file" id="temp_file" accept="image/*" class="hidden">
                </div>

                <div id="images_preview" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>

                <input type="file" name="files[]" id="real_files" multiple class="hidden">
            </div>

            <div class="mb-8">
                <textarea name="notes" placeholder="comments..." rows="2" class="input-style p-4 rounded-2xl w-full resize-none"></textarea>
            </div>

            <button type="submit" class="btn-orange w-full text-white font-bold py-5 rounded-2xl text-xl shadow-lg">
                <i class="fas fa-paper-plane ml-2"></i>   <?php echo $translations['Confirm and submit the request']; ?>
            </button>
        </form>
    </div>

    <script>
        const tempFileInput = document.getElementById('temp_file');
        const realFileInput = document.getElementById('real_files');
        const previewGrid = document.getElementById('images_preview');

        // مصفوفة لحفظ الملفات المختارة
        let filesArray = [];

        tempFileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                filesArray.push(file); // إضافة الملف للمصفوفة

                renderPreview(); // تحديث الشكل
                syncToRealInput(); // تحديث البيانات التي ستُرسل

                this.value = ''; // تصفير الحقل المؤقت للسماح بإضافة صورة أخرى
            }
        });

        function renderPreview() {
            previewGrid.innerHTML = '';
            filesArray.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative animate__animated animate__zoomIn';
                    div.innerHTML = `
                        <div class="bg-white p-1 rounded-xl border border-turquoise shadow-sm overflow-hidden">
                            <img src="${e.target.result}" class="h-24 w-full object-cover rounded-lg">
                            <button type="button" onclick="removeImg(${index})" class="absolute -top-1 -right-1 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center text-[10px] shadow-lg">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    `;
                    previewGrid.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        }

        function removeImg(index) {
            filesArray.splice(index, 1);
            renderPreview();
            syncToRealInput();
        }

        function syncToRealInput() {
            const dataTransfer = new DataTransfer();
            filesArray.forEach(file => dataTransfer.items.add(file));
            realFileInput.files = dataTransfer.files;
        }

        // تنبيهات النجاح والفشل
        <?php if ($status === "success"): ?>
            Swal.fire({
                icon: 'success',
                title: 'تم الطلب بنجاح',
                confirmButtonColor: '#48D1CC'
            });
        <?php elseif ($status === "error"): ?>
            Swal.fire({
                icon: 'error',
                title: 'فشل الإرسال',
                text: 'حاول مجدداً',
                confirmButtonColor: '#FFA500'
            });
        <?php endif; ?>
    </script>
</body>

</html>