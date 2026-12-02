<?php
include 'db.php';
$status = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_message'])) {

  
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    
    $nom = $conn->real_escape_string($_POST['nom']);
    $email = $conn->real_escape_string($_POST['email']);
    $sujet = $conn->real_escape_string($_POST['sujet']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO messages (nom, email, sujet, message) VALUES ('$nom', '$email', '$sujet', '$message')";

    if ($conn->query($sql) === TRUE) {
        $status = "success";
    } else {
        $status = "error";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl" >
<head>
       <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <title>Diversion Voyage - Home</title>
    <style>
        .nav-scrolled { background: rgba(0, 0, 0, 0.85) !important; height: 70px !important; backdrop-filter: blur(10px); }
        .nav-link-effect { position: relative; }
        .nav-link-effect::after { content: ''; position: absolute; width: 0; height: 2px; bottom: 0; left: 0; background-color: #3b82f6; transition: width 0.3s ease; }
        .nav-link-effect:hover::after { width: 100%; }
        nav img { height: 55px; padding: 6px 10px; background: white; border-radius: 20px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); transition: all 0.3s ease; }
        nav img:hover { transform: scale(1.08); box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15); }
    </style>
</head>
<body class="bg-gray-100 overflow-x-hidden">

<nav id="main-nav" class="backdrop-blur-md fixed w-full z-[60] top-0 text-white bg-black/20 border-b border-white/10 transition-all duration-300 h-20 flex items-center">
    <div class="max-w-7xl mx-auto px-4 w-full flex items-center justify-between">

        <div class="flex items-center">
            <img src="Sweet.jpg" alt="الشعار" class="h-12 w-auto object-contain">
        </div>

        <div class="hidden lg:flex items-center h-full text-xs font-bold uppercase tracking-widest">

            <a href="index.php" class="nav-link-effect px-4 h-full flex items-center transition hover:text-blue-400">
                الرئيسية
            </a>

            <a href="consular_invitation.php" class="nav-link-effect px-4 h-full flex items-center transition hover:text-blue-400">
                طلب دعوة قنصلية
            </a>

            <a href="order_visa.php" class="nav-link-effect px-4 h-full flex items-center transition hover:text-blue-400">
                طلب فيزا
            </a>

            <a href="f3.php" class="nav-link-effect px-4 h-full flex items-center transition hover:text-blue-400">
                 حالة الطلب
            </a>

            <a href="trips.php" class="nav-link-effect px-4 h-full flex items-center transition hover:text-blue-400">
                الرحلات المنظمة
            </a>
            <a href="trips_booking.php" class="nav-link-effect nav-link-effect-active px-4 py-2 transition">انشاء رحلة </a>
 <a href="flight_bookings.php" class="nav-link-effect px-4 py-2 transition "> حجز تدكرة طيران</a>
            <a href="contact.php"
               class="ml-4 bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded-full transition duration-300 shadow-lg shadow-blue-500/50 scale-105">
                اتصل بنا
            </a>
        </div>

        <div class="lg:hidden flex items-center">
            <button id="mobile-menu-button" class="text-2xl focus:outline-none hover:text-blue-400 transition">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="fixed top-0 right-0 h-screen w-[280px] bg-slate-900/95 backdrop-blur-2xl transform translate-x-full transition-transform duration-500 z-[100] shadow-[-10px_0_40px_rgba(0,0,0,0.5)] flex flex-col border-l border-white/10">
    
        <div class="flex-none p-6 border-b border-white/10 flex items-center justify-between bg-white/5">
            <span class="font-black tracking-tighter text-xl">Sweet Travel</span>
            <button id="close-menu" class="w-10 h-10 flex items-center justify-center rounded-full bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white transition-all">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <div class="flex-grow overflow-y-auto overflow-x-hidden px-4 py-8 space-y-3 text-right">

            <a href="index.php" class="flex items-center justify-end space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-blue-400 transition-all">
                <span class="font-medium text-sm uppercase tracking-wide">الرئيسية</span>
            </a>

            <a href="consular_invitation.php" class="flex items-center justify-end space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-blue-400 transition-all">
                <span class="font-medium text-sm uppercase tracking-wide">طلب دعوة قنصلية</span>
            </a>

            <a href="order_visa.php" class="flex items-center justify-end space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-blue-400 transition-all">
                <span class="font-medium text-sm uppercase tracking-wide">طلب فيزا</span>
            </a>

           <a href="f3.php" class="flex items-center justify-end space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-blue-400 transition-all">
                <span class="font-medium text-sm uppercase tracking-wide">حالة الطلب </span>
            </a>
<a href="flight_bookings.php" 
   class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-[#48D1CC] hover:text-white hover:shadow-lg hover:shadow-[#48D1CC]/20 transition-all duration-300 group">
    <span class="font-medium text-sm uppercase tracking-wide">حجز تدكرة طيران </span>
</a>
            <a href="trips.php" class="flex items-center justify-end space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-blue-400 transition-all">
                <span class="font-medium text-sm uppercase tracking-wide">الرحلات المنظمة</span>
            </a>
   <a href="trips_booking.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                    <span class="font-medium text-sm uppercase tracking-wide">انشاء رحلة  </span>
                </a>
            <a href="contact.php" class="flex items-center justify-end space-x-4 p-4 rounded-2xl bg-blue-600 text-white shadow-xl shadow-blue-600/30 transition-all">
                <span class="font-bold text-sm uppercase tracking-wide">اتصل بنا</span>
            </a>

        </div>

        <div class="p-6 bg-black/20 border-t border-white/10">
            <a href="contact.php"
               class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold py-4 rounded-2xl flex items-center justify-center gap-3 shadow-lg transition-all active:scale-95">
                <i class="fa-solid fa-comment-dots"></i> أرسل رسالة الآن
            </a>
        </div>

    </div>

    <div id="overlay" class="fixed inset-0 bg-black/60 hidden z-[65] backdrop-blur-sm"></div>
</nav>

<section class="relative h-screen w-full overflow-hidden">
    <img src="images/contact.jpg" class="absolute inset-0 w-full h-full object-cover" alt="Hero Background">
    <div class="absolute inset-0 bg-black/40"></div> 
    
    <div class="relative h-full flex flex-col items-center justify-center text-center text-white px-4">
        <h1 class="text-5xl md:text-7xl font-bold mb-6 tracking-tight">استكشف العالم معنا</h1>
        <p class="text-lg md:text-xl max-w-2xl text-gray-200 mb-8">نقدم لك أفضل الخدمات القنصلية ورحلات السفر المنظمة لتجربة لا تُنسى</p>
       <button onclick="document.getElementById('contact').scrollIntoView({ behavior: 'smooth' });" 
        class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-full font-bold transition-all transform hover:scale-105 shadow-xl">
    تواصل معنا الان 
</button>
    </div>
</section>

<section id="contact" class="py-20 bg-slate-50 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-64 h-64 bg-blue-100/50 rounded-full blur-3xl -z-10"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-50 rounded-full blur-3xl -z-10"></div>

    <div class="max-w-7xl mx-auto px-4">
        
        <div class="text-center mb-16 animate-fade-in">
            <div class="flex items-center justify-center gap-3 mb-4">
                <span class="h-1 w-8 bg-blue-600 rounded-full"></span>
                <span class="text-blue-600 font-black uppercase tracking-[0.2em] text-sm">تواصل مباشر</span>
                <span class="h-1 w-8 bg-blue-600 rounded-full"></span>
            </div>
            <h2 class="text-3xl md:text-5xl font-black text-slate-900 mb-4 tracking-tight">نحن هنا للإجابة على استفساراتك</h2>
            <p class="text-slate-500 max-w-2xl mx-auto text-lg font-light">سواء كنت تخطط لرحلتك القادمة أو لديك استفسار بسيط، فريقنا جاهز لمساعدتك.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <div class="lg:col-span-8 order-1 lg:order-1">
                <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 p-8 md:p-12 border border-white relative overflow-hidden">
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold text-slate-900 mb-6 flex items-center gap-3">
                            <i class="fa-solid fa-paper-plane text-blue-600"></i>
                            أرسل رسالة سريعة
                        </h3>

                        <?php if($status == "success"): ?>
                            <div class="mb-6 p-4 bg-green-50 text-green-700 rounded-2xl border border-green-100 flex items-center gap-3 animate-bounce-short">
                                <i class="fa-solid fa-circle-check"></i>
                                <span class="font-bold">تم الإرسال بنجاح! سنتصل بك قريباً.</span>
                            </div>
                        <?php elseif($status == "error"): ?>
                            <div class="mb-6 p-4 bg-red-50 text-red-700 rounded-2xl border border-red-100 flex items-center gap-3">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span class="font-bold">عذراً، حدث خطأ. حاول مرة أخرى.</span>
                            </div>
                        <?php endif; ?>

                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" class="space-y-5">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="space-y-2">
                                    <label class="text-sm font-bold text-slate-700 mr-2">الاسم الكامل</label>
                                    <input type="text" name="nom" placeholder="محمد أحمد" required
                                           class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none transition-all duration-300 shadow-sm">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-bold text-slate-700 mr-2">البريد الإلكتروني</label>
                                    <input type="email" name="email" placeholder="email@example.com" required
                                           class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none transition-all duration-300 shadow-sm text-left font-sans">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 mr-2">الموضوع</label>
                                <input type="text" name="sujet" placeholder="عن ماذا تود الاستفسار؟" required
                                       class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none transition-all duration-300 shadow-sm">
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-slate-700 mr-2">رسالتك</label>
                                <textarea name="message" placeholder="اكتب تفاصيل استفسارك هنا..." rows="5" required
                                          class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none transition-all duration-300 shadow-sm resize-none"></textarea>
                            </div>
                            
                            <button type="submit" name="submit_message"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-2xl transition-all duration-300 shadow-xl shadow-blue-600/30 transform hover:-translate-y-1 active:scale-95 flex items-center justify-center gap-3 text-lg">
                                <span>إرسال الرسالة</span>
                                <i class="fa-solid fa-paper-plane-top"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 order-2 lg:order-2 space-y-6">
                
                <div class="bg-white p-6 rounded-[2rem] shadow-lg border border-slate-50 flex items-center gap-5 group hover:bg-blue-600 transition-all duration-500">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 group-hover:bg-white/20 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-location-dot text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 group-hover:text-white transition-colors">مقر الوكالة</h4>
                        <p class="text-slate-500 text-sm group-hover:text-blue-100 transition-colors">وسط مدينة الجزائر</p>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[2rem] shadow-lg border border-slate-50 group hover:border-blue-200 transition-all duration-500">
                    <div class="flex items-center gap-5 mb-6">
                        <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600">
                            <i class="fa-solid fa-phone-volume text-2xl"></i>
                        </div>
                        <h4 class="font-bold text-slate-900 text-xl">اتصل بنا</h4>
                    </div>
                    <div class="space-y-3 mr-2">
                        <a href="tel:0563502065" class="flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                            <span class="text-slate-600 font-medium group-hover/item:text-blue-600 transition-colors">0563.50.20.65</span>
                            <i class="fa-solid fa-chevron-left text-[10px] text-slate-300"></i>
                        </a>
                        <a href="tel:0662363635" class="flex items-center justify-between p-3 rounded-xl hover:bg-slate-50 transition-colors group/item">
                            <span class="text-slate-600 font-medium group-hover/item:text-blue-600 transition-colors">0662.36.36.35</span>
                            <i class="fa-solid fa-chevron-left text-[10px] text-slate-300"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-[#1877F2] to-[#0a56b9] p-8 rounded-[2rem] shadow-xl text-white relative overflow-hidden group">
                    <i class="fa-brands fa-facebook absolute -bottom-10 -right-10 text-[120px] opacity-10 group-hover:rotate-12 transition-transform duration-700"></i>
                    <h4 class="font-bold text-xl mb-4">تابعنا على فيسبوك</h4>
                    <p class="text-blue-100 text-sm mb-6 leading-relaxed">كن أول من يعرف عن عروضنا الحصرية والرحلات الجديدة.</p>
                    <a href="https://www.facebook.com/share/1Cv4Mpcomt/?mibextid=wwXIfr" target="_blank"
                       class="inline-flex items-center gap-2 bg-white text-[#1877F2] px-8 py-3 rounded-xl font-black text-sm hover:shadow-2xl transition-all active:scale-95">
                        <i class="fa-brands fa-facebook text-lg"></i>
                        <span>زيارة الصفحة</span>
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>


<section class="w-full px-4 mb-20">
    <div class="max-w-7xl mx-auto">
        <div class="relative w-full h-[450px] rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3198.2810724725223!2d3.1926551!3d36.7158103!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x128e519963608c2f%3A0xcb77669c88bdb743!2sSweet%20Travel%26Events!5e0!3m2!1sfr!2sdz!4v1770939271160!5m2!1sfr!2sdz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="absolute top-0 left-0 w-full h-full" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>

<script>
    const menuBtn = document.getElementById('mobile-menu-button');
    const closeBtn = document.getElementById('close-menu');
    const mobileMenu = document.getElementById('mobile-menu');
    const overlay = document.getElementById('overlay');

    function toggleMenu() {
        mobileMenu.classList.toggle('translate-x-full');
        overlay.classList.toggle('hidden');
    }

    menuBtn.addEventListener('click', toggleMenu);
    closeBtn.addEventListener('click', toggleMenu);
    overlay.addEventListener('click', toggleMenu);
</script>

</body>
</html>