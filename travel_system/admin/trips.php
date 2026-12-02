<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
require_once(__DIR__ . "/../db.php");

// تحديد الصفحة الحالية لتلوين الرابط النشط في السايدبار
$current_page = basename($_SERVER['PHP_SELF']);

// --- منطق حذف الرحلة ---
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];

    // حذف الصور من السيرفر قبل حذف السجل
    $res = $conn->query("SELECT image FROM trips WHERE id = $id");
    if($res && $row = $res->fetch_assoc()){
        if(!empty($row['image'])){
            $imgs = explode(";", $row['image']);
            foreach($imgs as $img){
                $path = __DIR__ . "/../" . $img;
                if(file_exists($path)){
                    unlink($path);
                }
            }
        }
    }

    // حذف السجل من قاعدة البيانات
    $conn->query("DELETE FROM trips WHERE id = $id");

    header("Location: trips.php");
    exit;
}

// --- جلب الرحلات مع اسم الوجهة ---
$sql = "SELECT trips.*, destinations.name AS destination_name
        FROM trips
        LEFT JOIN destinations ON trips.destination_id = destinations.id
        ORDER BY trips.id DESC";

$trips = $conn->query($sql);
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
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الرحلات</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; }
        /* كلاس الرابط النشط */
        .sidebar-active { 
            background-color: #eff6ff; 
            color: #1d4ed8; 
            border-left: 4px solid #1d4ed8; 
            font-weight: bold;
        }
    </style>
     <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
</head>
<body class="bg-gray-50 flex flex-col lg:flex-row min-h-screen">

<header class="lg:hidden bg-white border-b p-4 flex justify-between items-center sticky top-0 z-50">
    <h1 class="text-xl font-bold text-gray-800">إدارة الرحلات</h1>
    <button id="mobile-menu-button" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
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

<main class="flex-1 h-screen overflow-y-auto">
    <div class="max-w-7xl mx-auto p-4 md:p-8">
        
      <div class="flex flex-wrap items-center justify-between gap-4 mb-8">

    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-800">إدارة الرحلات</h1>

    

    <a href="destination.php" 

       class="flex items-center justify-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm md:text-base font-bold rounded-xl shadow-md transition-all active:scale-95">

        <i class="fas fa-map-marker-alt ml-2"></i>

        <span>إدارة الوجهات</span>

    </a>  <span class="bg-blue-100 text-blue-800 text-sm font-semibold px-4 py-1 rounded-full">العدد الإجمالي: <?= $trips->num_rows ?></span>

</div>

        <div class="lg:hidden mb-6 flex justify-between items-center bg-blue-50 p-3 rounded-lg">
             <span class="text-blue-800 text-sm font-bold">قائمة الرحلات المتاحة</span>
             <span class="bg-blue-600 text-white text-xs px-2 py-1 rounded-md"><?= $trips->num_rows ?> رحلة</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-6">

            <?php while($trip = $trips->fetch_assoc()): 
                $firstImage = '';
                if(!empty($trip['image'])){
                    $imgs = explode(";", $trip['image']);
                    $firstImage = "../" . $imgs[0];
                }
            ?>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group">
                
                <div class="relative h-52 w-full overflow-hidden rounded-t-2xl">
                    <?php if($firstImage): ?>
                        <img src="<?= $firstImage ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <?php else: ?>
                        <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                            لا توجد صورة
                        </div>
                    <?php endif; ?>
                    <div class="absolute top-3 right-3 bg-white/95 backdrop-blur px-3 py-1.5 rounded-lg shadow-sm text-sm font-bold text-blue-600">
                        <?= number_format($trip['price']) ?> دج
                    </div>
                </div>

                <div class="p-5">
                    <h2 class="text-xl font-bold mb-3 text-gray-800 truncate"><?= htmlspecialchars($trip['title']) ?></h2>
                    
                    <div class="space-y-2 mb-5">
                        <div class="flex items-center text-gray-600 text-sm font-medium">
                            <svg class="w-4 h-4 ml-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            <?= htmlspecialchars($trip['destination_name']) ?>
                        </div>
                        <div class="flex items-center text-gray-500 text-sm">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            تبدأ في: <?= $trip['start_date'] ?>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <a href="edit.php?id=<?= $trip['id'] ?>"
                           class="flex-1 text-center bg-gray-100 text-gray-700 py-2.5 rounded-xl font-bold hover:bg-gray-200 transition-colors">
                            عرض
                        </a>

                        <button onclick="confirmDelete(<?= $trip['id'] ?>, '<?= addslashes(htmlspecialchars($trip['title'])) ?>')"
                            class="flex-1 bg-red-50 text-red-600 py-2.5 rounded-xl font-bold hover:bg-red-600 hover:text-white transition-all duration-300">
                            حذف
                        </button>
                    </div>
                </div>
            </div>

            <?php endwhile; ?>

        </div>
    </div>
</main>

<script>
const sidebar = document.getElementById('sidebar');
const mobileMenuBtn = document.getElementById('mobile-menu-button');

// فتح/إغلاق القائمة في الهاتف
mobileMenuBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    sidebar.classList.toggle('translate-x-full');
});

// إغلاق القائمة عند الضغط على المحتوى الرئيسي
document.addEventListener('click', (e) => {
    if (!sidebar.contains(e.target) && window.innerWidth < 1024) {
        sidebar.classList.add('translate-x-full');
    }
});

function confirmDelete(id, title) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: `سيتم حذف رحلة "${title}" بشكل نهائي مع صورها!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'نعم، احذفها',
        cancelButtonText: 'إلغاء',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'جاري تنفيذ الطلب...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });
            window.location.href = "trips.php?delete=" + id;
        }
    })
}
</script>

</body>
</html>