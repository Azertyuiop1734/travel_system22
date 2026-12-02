<?php include "lang.php"; ?>
<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
require_once(__DIR__ . "/../db.php");

// تحديد الصفحة الحالية لتلوين الرابط النشط
$current_page = basename($_SERVER['PHP_SELF']);

// 1. جلب إجمالي عدد الرحلات
$trips_count = $conn->query("SELECT COUNT(*) as total FROM trips")->fetch_assoc()['total'];

// 2. جلب إجمالي الحجوزات الجديدة (قيد المعالجة)
$new_bookings_count = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE state = 'InProcess'")->fetch_assoc()['total'];

// 3. حساب متوسط التقييمات لجميع الرحلات
$avg_rating_res = $conn->query("SELECT AVG(rating) as avg_rate FROM trips WHERE rating > 0")->fetch_assoc();
$avg_rating = $avg_rating_res['avg_rate'] ? round($avg_rating_res['avg_rate'], 1) : "0.0";

// 4. حساب إيرادات الشهر الحالي (للحجوزات المقبولة فقط)
$current_month = date('m');
$current_year = date('Y');
$revenue_query = "
    SELECT SUM(t.price) as total_revenue 
    FROM bookings b 
    JOIN trips t ON b.service_id = t.id 
    WHERE b.state = 'Accepted' 
    AND MONTH(b.booking_date) = '$current_month' 
    AND YEAR(b.booking_date) = '$current_year'";
$revenue_res = $conn->query($revenue_query)->fetch_assoc();
$monthly_revenue = $revenue_res['total_revenue'] ? number_format($revenue_res['total_revenue'], 0) : "0";
?>
<?php
// جلب عدد الرسائل من جدول messages
$query_count = "SELECT COUNT(*) as total FROM messages";
$result_count = mysqli_query($conn, $query_count);
$row_count = mysqli_fetch_assoc($result_count);
$message_count = $row_count['total'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الرئيسية - لوحة التحكم</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Cairo', sans-serif; }
        .sidebar-active { background-color: #eff6ff; color: #1d4ed8; border-left: 4px solid #1d4ed8; font-weight: bold; }
        .welcome-gradient { background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%); }
        /* تحسين مظهر السايدبار في الهواتف */
        @media (max-width: 1024px) {
            .sidebar-open { transform: translateX(0); }
            .sidebar-closed { transform: translateX(100%); }
        }
    </style>
     <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
</head>
<body class="bg-gray-50 flex flex-col lg:flex-row min-h-screen relative overflow-x-hidden">

<header class="lg:hidden bg-white border-b p-4 flex justify-between items-center sticky top-0 z-50 shadow-sm">
    <div class="flex items-center gap-2">
        <img src="../images/logo1.jpg" alt="Logo" class="h-8 rounded shadow-sm">
        <span class="font-bold text-blue-600">لوحة التحكم</span>
    </div>
    <button id="mobile-menu-button" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
        <i class="fas fa-bars text-2xl"></i>
    </button>
</header>

<aside id="sidebar" class="fixed inset-y-0 right-0 z-[60] w-64 bg-white border-l border-gray-200 transition-transform duration-300 transform translate-x-full lg:translate-x-0 lg:static lg:inset-0 shadow-2xl lg:shadow-none">
    <div class="flex flex-col h-full overflow-y-auto">
        <div class="flex flex-col items-center justify-center py-8 border-b">
            <img src="../images/logo1.jpg" alt="Logo" class="h-16 w-16 mb-3 rounded-xl shadow-md object-cover">
            <span class="text-xl font-extrabold text-blue-600">Sweet Travel</span>
        </div>

          <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="home_page.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl transition-all <?= ($current_page == 'home_page.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                <i class="fas fa-th-large ml-3 w-5 text-center"></i><span>الرئيسية</span>
            </a>
         <a href="messages.php" 
   class="flex items-center justify-between px-4 py-3 text-gray-700 rounded-xl transition-all <?= ($current_page == 'messages.php') ? 'sidebar-active bg-blue-50 text-blue-600' : 'hover:bg-gray-100' ?>">
    
    <div class="flex items-center">
        <i class="fas fa-envelope-open-text ml-3 w-5 text-center text-lg"></i>
        <span class="font-bold text-sm">رسائل العملاء</span>
    </div>

    <?php if($message_count > 0): ?>
        <span class="flex items-center justify-center bg-blue-600 text-white text-[10px] font-bold h-5 min-w-[20px] px-1.5 rounded-full shadow-lg shadow-blue-200 animate-pulse">
            <?php echo $message_count; ?>
        </span>
    <?php endif; ?>
</a>
            <a href="trips.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl transition-all <?= ($current_page == 'trips.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                <i class="fas fa-plane ml-3 w-5 text-center"></i><span>الرحلات و الخدمات</span>
            </a>
            <a href="admin.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl transition-all <?= ($current_page == 'admin.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                <i class="fas fa-plus-circle ml-3 w-5 text-center"></i><span>إضافة رحلة </span>
            </a>
                <a href="flight_trips_bookings.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl transition-all <?= ($current_page == 'bookings.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                    <i class="fas fa-ticket-alt ml-3 w-5 text-center"></i><span> حجوزات التداكر و انشاء الرحلات </span>
                </a>
                <a href="bookings.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl transition-all <?= ($current_page == 'bookings.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                    <i class="fas fa-ticket-alt ml-3 w-5 text-center"></i><span>حجوزات الرحلات و الخدمات</span>
                </a>
             <a href="archived_bookings.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl transition-all <?= ($current_page == 'archived_bookings.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                <i class="fas fa-archive ml-3 w-5 text-center"></i><span>الأرشيف</span>
            </a>
            <hr class="my-4 border-gray-100">
            <p class="text-[10px] font-bold text-gray-400 px-4 mb-2 uppercase tracking-widest">إدارة متقدمة</p>
            <a href="view_services.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl transition-all <?= ($current_page == 'view_services.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                <i class="fas fa-file-signature ml-3 w-5 text-center"></i><span>أنواع الخدمات</span>
            </a>
            <a href="add_service.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl transition-all <?= ($current_page == 'add_service.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                <i class="fas fa-concierge-bell ml-3 w-5 text-center"></i><span>إضافة  خدمة</span>
            </a>
            <a href="destination.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl transition-all <?= ($current_page == 'destination.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                <i class="fas fa-map-marked-alt ml-3 w-5 text-center"></i><span>إضافة وجهة جديدة</span>
            </a>
            
        </nav>

        <div class="p-4 border-t">
            <a href="logout.php" class="flex items-center px-4 py-3 text-red-600 rounded-xl hover:bg-red-50 transition-all font-bold">
                <i class="fas fa-sign-out-alt ml-3 w-5 text-center"></i><span>تسجيل الخروج</span>
            </a>
        </div>
    </div>
</aside>

<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-[55] hidden lg:hidden"></div>

<main class="flex-1 h-screen overflow-y-auto bg-gray-50">
    <div class="p-4 md:p-8 space-y-8">
        
        <section class="welcome-gradient rounded-3xl p-8 text-white relative overflow-hidden shadow-lg border-b-4 border-blue-700">
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="text-center md:text-right">
                    <h1 class="text-3xl md:text-4xl font-extrabold mb-2">أهلاً بك مجدداً! 👋</h1>
                    <p class="text-blue-100 text-lg opacity-90">إليك تحديثات المنصة لهذا اليوم.</p>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-2xl">
                    <i class="fas fa-globe-americas"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm font-semibold">إجمالي الرحلات</p>
                    <p class="text-2xl font-bold text-gray-800"><?= $trips_count ?></p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="w-14 h-14 bg-green-100 text-green-600 rounded-xl flex items-center justify-center text-2xl">
                    <i class="fas fa-bell animate-pulse"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm font-semibold">حجوزات بانتظار الرد</p>
                    <p class="text-2xl font-bold text-gray-800"><?= $new_bookings_count ?></p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center text-2xl">
                    <i class="fas fa-star"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm font-semibold">متوسط التقييم</p>
                    <p class="text-2xl font-bold text-gray-800"><?= $avg_rating ?></p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md transition-shadow">
                <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-2xl">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm font-semibold">إيرادات الشهر (د.ج)</p>
                    <p class="text-2xl font-bold text-gray-800"><?= $monthly_revenue ?></p>
                </div>
            </div>
        </section>

        <h2 class="text-xl font-bold text-gray-800 px-2">الوصول السريع</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="admin.php" class="group bg-white p-6 rounded-2xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-lg font-bold text-gray-800 group-hover:text-blue-600">إضافة رحلة</h4>
                        <p class="text-sm text-gray-500 mt-1">نشر عرض سفر جديد.</p>
                    </div>
                    <i class="fas fa-plus-circle text-gray-300 group-hover:text-blue-500 transition-colors"></i>
                </div>
            </a>
            <a href="bookings.php" class="group bg-white p-6 rounded-2xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-lg font-bold text-gray-800 group-hover:text-blue-600">معالجة الحجوزات</h4>
                        <p class="text-sm text-gray-500 mt-1">طلبات المسافرين الجدد.</p>
                    </div>
                    <i class="fas fa-tasks text-gray-300 group-hover:text-green-500 transition-colors"></i>
                </div>
            </a>
            <a href="destination.php" class="group bg-white p-6 rounded-2xl border border-gray-200 hover:border-blue-400 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-lg font-bold text-gray-800 group-hover:text-blue-600">الوجهات والدول</h4>
                        <p class="text-sm text-gray-500 mt-1">إدارة قائمة البلدان.</p>
                    </div>
                    <i class="fas fa-map-marker-alt text-gray-300 group-hover:text-red-500 transition-colors"></i>
                </div>
            </a>
        </div>
    </div>
</main>

<script>
    const sidebar = document.getElementById('sidebar');
    const mobileMenuBtn = document.getElementById('mobile-menu-button');
    const overlay = document.getElementById('sidebar-overlay');

    // فتح وإغلاق السايدبار في الجوال
    function toggleSidebar() {
        sidebar.classList.toggle('translate-x-full');
        overlay.classList.toggle('hidden');
    }

    if(mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleSidebar();
        });
    }

    // إغلاق السايدبار عند الضغط في أي مكان خارج أو على الخلفية المظلمة
    overlay.addEventListener('click', toggleSidebar);

    document.addEventListener('click', (e) => {
        if (!sidebar.contains(e.target) && !mobileMenuBtn.contains(e.target) && window.innerWidth < 1024) {
            sidebar.classList.add('translate-x-full');
            overlay.classList.add('hidden');
        }
    });
</script>

</body>
</html>