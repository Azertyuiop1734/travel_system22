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
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استعلام الحجوزات</title>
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
    <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
</head>
<body class="bg-gray-50 min-h-screen">
   <nav id="main-nav" class="backdrop-blur-md fixed w-full z-[60] top-0 text-white bg-black/20 border-b border-white/10 transition-all duration-300 h-20 flex items-center" dir="rtl">
    <div class="max-w-7xl mx-auto px-4 w-full flex items-center justify-between">

        <div class="flex items-center">
            <img src="Sweet.jpg" alt="الشعار" class="h-12 w-auto object-contain rounded-xl shadow-sm">
        </div>

        <div class="hidden lg:flex items-center h-full text-[11px] font-bold uppercase tracking-[0.15em]">
            <a href="index.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]">الرئيسية</a>
            <a href="consular_invitation.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]">طلب دعوة قنصلية</a>
            <a href="order_visa.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]">طلب فيزا</a>

            <a href="f3.php" class="nav-link-effect nav-link-effect-active px-4 py-2 transition text-[#48D1CC]">حالة الطلب</a>
            
            <a href="flight_bookings.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]">حجز تذكرة طيران</a>
            <a href="trips.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]">الرحلات المنظمة</a>
            <a href="trips_booking.php" class="nav-link-effect px-4 py-2 transition hover:text-[#48D1CC]">انشاء رحلة</a>
            
            <a href="contact.php" class="ml-6 bg-[#48D1CC] hover:bg-[#3ebbb9] px-6 py-2.5 rounded-full transition duration-300 shadow-lg shadow-[#48D1CC]/20 text-white">اتصل بنا</a>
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
                <span class="font-medium text-sm uppercase tracking-wide">الرئيسية</span>
            </a>

            <a href="consular_invitation.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide">طلب دعوة قنصلية</span>
            </a>

            <a href="order_visa.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide">طلب فيزا</span>
            </a>

            <a href="trips.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide">الرحلات المنظمة</span>
            </a>
            
            <a href="trips_booking.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide">انشاء رحلة</span>
            </a>

            <a href="flight_bookings.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                <span class="font-medium text-sm uppercase tracking-wide">حجز تذكرة طيران</span>
            </a>

            <a href="f3.php" class="flex items-center space-x-4 p-4 rounded-2xl bg-[#48D1CC] text-white shadow-xl shadow-[#48D1CC]/30 transition-all">
                <span class="font-bold text-sm uppercase tracking-wide">حالة الطلب</span>
            </a>
        </div>

        <div class="p-6 bg-black/20 border-t border-white/10">
            <a href="contact.php" class="w-full bg-[#48D1CC] text-white font-bold py-4 rounded-2xl flex items-center justify-center gap-3 shadow-lg active:scale-95 transition-all">
                <i class="fa-solid fa-comment-dots"></i> اتصل بنا
            </a>
        </div>
    </div>
</nav>
    <header class="bg-white border-b p-4 sticky top-0 z-50 shadow-sm">
        <div class="max-w-2xl mx-auto flex items-center justify-between">
            <a href="index.php" class="text-blue-600 font-bold"><i class="fas fa-arrow-right ml-2"></i>الرئيسية</a>
            <h1 class="text-lg font-bold text-gray-800 text-center">نتائج الاستعلام</h1>
            <div class="w-10"></div>
        </div>
    </header>

    <main class="max-w-2xl mx-auto p-4 mt-6">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 mb-8">
            <form action="" method="POST" class="space-y-4">
                <input type="text" name="full_name" required value="<?= htmlspecialchars($search_query) ?>"
                    class="w-full px-5 py-4 rounded-2xl border border-gray-200 text-center text-lg focus:ring-4 focus:ring-[#48D1CC]/10 outline-none">
                <button type="submit" class="w-full bg-[#48D1CC] text-white font-bold py-4 rounded-2xl hover:bg-[#3bb9b5] transition-all">تحديث البحث</button>
            </form>
        </div>

        <?php if (isset($_POST['full_name'])): ?>
            <div class="space-y-6">
                <?php if (count($results) > 0): ?>
                    <?php foreach ($results as $row): ?>
                        <?php 
                            // إصلاح: استخدام status بدلاً من state
                            $current_status = trim(mb_strtolower($row['status'])); 
                        ?>
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden border-r-4 
                            <?= ($current_status == 'accepted' || $current_status == 'مقبول') ? 'border-r-green-500' : 
                                (($current_status == 'rejected' || $current_status == 'مرفوض') ? 'border-r-red-500' : 'border-r-yellow-500') ?>">
                            
                            <div class="p-5">
                                <div class="flex justify-between items-start mb-3">
                                    <span class="text-[10px] font-bold px-2 py-1 rounded bg-gray-100 text-gray-500 uppercase"><?= $row['source'] ?></span>
                                    <span class="text-xs text-gray-400"><?= date('Y/m/d - H:i', strtotime($row['booking_date'])) ?></span>
                                </div>

                                <h4 class="font-bold text-gray-800 text-lg mb-4"><?= htmlspecialchars($row['full_name']) ?></h4>

                                <div class="flex items-center justify-between">
                                    <?php
                                    // التحقق من الحالة باللغتين لضمان الظهور
                                    if ($current_status == 'accepted' || $current_status == 'مقبول') {
                                        echo '<span class="text-green-600 font-bold flex items-center text-sm"><i class="fas fa-check-circle ml-1"></i> تم قبول الطلب</span>';
                                    } elseif ($current_status == 'rejected' || $current_status == 'مرفوض') {
                                        echo '<span class="text-red-600 font-bold flex items-center text-sm"><i class="fas fa-times-circle ml-1"></i> الطلب مرفوض</span>';
                                    } else {
                                        echo '<span class="text-yellow-600 font-bold flex items-center text-sm"><i class="fas fa-clock ml-1"></i> قيد المراجعة</span>';
                                    }
                                    ?>
                                </div>

                                <?php if (($current_status == 'rejected' || $current_status == 'مرفوض') && !empty($row['rejection_reason']) && $row['rejection_reason'] != 'NULL'): ?>
                                    <div class="mt-4 p-4 bg-red-50 rounded-xl border border-red-100 text-red-700">
                                        <p class="text-xs font-bold mb-1 opacity-70">سبب الرفض:</p>
                                        <p class="text-sm font-semibold"><?= htmlspecialchars($row['rejection_reason']) ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-20 bg-white rounded-3xl border-2 border-dashed border-gray-100 text-gray-400">لا توجد سجلات مطابقة.</div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>