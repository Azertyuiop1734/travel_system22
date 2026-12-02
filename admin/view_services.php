<?php
session_start();
require_once(__DIR__ . "/../db.php");

$current_page = basename($_SERVER['PHP_SELF']);

// 1. معالجة عملية الحذف
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $delete_query = "DELETE FROM services WHERE id = $id";
    if (mysqli_query($conn, $delete_query)) {
        header("Location: view_services.php?status=deleted");
        exit;
    }
}

// 2. جلب الخدمات مع وثائقها
// 2. جلب الخدمات مع وثائقها ونوعها
// 2. جلب الخدمات مع وثائقها بكل اللغات
$query = "SELECT s.id, s.name as service_name, s.type as service_type, 
          GROUP_CONCAT(rd.document_name_ar SEPARATOR ' || ') as docs_ar,
          GROUP_CONCAT(rd.document_name_fr SEPARATOR ' || ') as docs_fr,
          GROUP_CONCAT(rd.document_name_en SEPARATOR ' || ') as docs_en
          FROM services s
          LEFT JOIN required_documents rd ON s.id = rd.service_id
          GROUP BY s.id
          ORDER BY s.id DESC";

$result = mysqli_query($conn, $query);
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
    <title>إدارة الخدمات</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Cairo', sans-serif; }
        .sidebar-active { background-color: #eff6ff; color: #1d4ed8; border-left: 4px solid #1d4ed8; font-weight: bold; }
    </style>
     <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
</head>
<body class="bg-gray-50 flex flex-col lg:flex-row min-h-screen">

<header class="lg:hidden bg-white border-b p-4 flex justify-between items-center sticky top-0 z-50 shadow-sm">
    <div class="flex items-center gap-2">
        <img src="../images/logo1.jpg" alt="Logo" class="h-8 rounded">
        <span class="font-bold text-blue-600"> Sweet Travel</span>
    </div>
    <button id="mobile-menu-button" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
        <i class="fas fa-bars text-2xl"></i>
    </button>
</header>

<aside id="sidebar" class="fixed inset-y-0 right-0 z-[60] w-64 bg-white border-l border-gray-200 transition-transform transform translate-x-full lg:translate-x-0 lg:static lg:inset-0 shadow-2xl lg:shadow-none">
    <div class="flex flex-col h-full">
        <div class="flex flex-col items-center justify-center py-8 border-b">
            <img src="../images/logo1.jpg" alt="Logo" class="h-16 w-16 mb-2 rounded-xl shadow-sm object-cover">
            <h1 class="text-xl font-extrabold text-blue-600">إدارة الخدمات</h1>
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
            <a href="logout.php" class="flex items-center px-4 py-3 text-red-600 rounded-xl hover:bg-red-50 transition-all">
                <i class="fas fa-sign-out-alt ml-3 w-5"></i><span>تسجيل الخروج</span>
            </a>
        </div>
    </div>
</aside>

<main class="flex-1 h-screen overflow-y-auto">
    <div class="max-w-6xl mx-auto p-4 md:p-8">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 border-r-4 border-blue-600 pr-4">الخدمات المتاحة</h1>
                <p class="text-gray-500 text-sm mt-1 mr-4 tracking-wide">إدارة قائمة الخدمات والوثائق المطلوبة لكل منها</p>
            </div>
            <a href="admin.php" class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-100 flex items-center justify-center gap-2 font-bold">
                <i class="fas fa-plus-circle"></i> إضافة خدمة جديدة
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                  <thead>
    <tr class="bg-gray-800 text-white">
        <th class="p-4 text-sm font-semibold">ID</th>
        <th class="p-4 text-sm font-semibold">اسم الخدمة</th>
        <th class="p-4 text-sm font-semibold text-center">نوع الخدمة</th> <th class="p-4 text-sm font-semibold">الوثائق المطلوبة</th>
        <th class="p-4 text-sm font-semibold text-center">الإجراءات</th>
    </tr>
</thead>
<tbody class="divide-y divide-gray-100">
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr class="hover:bg-blue-50/30 transition group">
            <td class="p-4 text-gray-400 text-sm">#<?= $row['id'] ?></td>
            <td class="p-4">
                <span class="font-bold text-gray-800 text-lg"><?= htmlspecialchars($row['service_name']) ?></span>
            </td>
            
            <td class="p-4 text-center">
                <?php 
                $type = $row['service_type'];
                $badge_class = "bg-gray-100 text-gray-600"; 
                
                if($type == 'طلب فيزة') $badge_class = "bg-purple-100 text-purple-700 border border-purple-200";
                elseif($type == 'دعوة قنصلية') $badge_class = "bg-amber-100 text-amber-700 border border-amber-200";
                elseif($type == 'رحلة منضمة') $badge_class = "bg-emerald-100 text-emerald-700 border border-emerald-200";
                ?>
                <span class="<?= $badge_class ?> px-3 py-1 rounded-full text-xs font-bold">
                    <?= htmlspecialchars($type ?: 'غير محدد') ?>
                </span>
            </td>

           <td class="p-4">
    <div class="space-y-2">
        <div class="flex flex-wrap gap-1">
            <span class="text-[10px] bg-gray-200 px-1 rounded text-gray-500 font-bold">AR</span>
            <?php 
            if ($row['docs_ar']) {
                foreach(explode(' || ', $row['docs_ar']) as $doc) {
                    echo '<span class="bg-white text-blue-600 px-2 py-0.5 rounded border border-blue-100 text-[11px]">'.htmlspecialchars($doc).'</span>';
                }
            } else { echo '<span class="text-red-400 text-[11px]">لا توجد وثائق</span>'; }
            ?>
        </div>
        
        <div class="flex flex-wrap gap-1">
            <span class="text-[10px] bg-blue-100 px-1 rounded text-blue-500 font-bold">FR</span>
            <?php 
            if ($row['docs_fr']) {
                foreach(explode(' || ', $row['docs_fr']) as $doc) {
                    echo '<span class="bg-gray-50 text-gray-600 px-2 py-0.5 rounded border border-gray-100 text-[11px]">'.htmlspecialchars($doc).'</span>';
                }
            } else { echo '<span class="text-gray-300 text-[11px]">Missing / مفقودة</span>'; }
            ?>
        </div>

        <div class="flex flex-wrap gap-1">
            <span class="text-[10px] bg-green-100 px-1 rounded text-green-600 font-bold">EN</span>
            <?php 
            if ($row['docs_en']) {
                foreach(explode(' || ', $row['docs_en']) as $doc) {
                    echo '<span class="bg-gray-50 text-green-700 px-2 py-0.5 rounded border border-green-50 text-[11px]">'.htmlspecialchars($doc).'</span>';
                }
            } else { echo '<span class="text-gray-300 text-[11px]">Missing / مفقودة</span>'; }
            ?>
        </div>
    </div>
</td>

            <td class="p-4 text-center">
                <div class="flex items-center justify-center gap-2">
                 
                    <button onclick="confirmDelete(<?= $row['id'] ?>)" 
                            class="bg-red-50 text-red-500 w-9 h-9 rounded-xl hover:bg-red-500 hover:text-white transition-all flex items-center justify-center group-hover:shadow-md">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php endif; ?>
</tbody>
                 
                </table>
            </div>
        </div>
    </div>
</main>

<script>
    // التحكم في قائمة الجوال
    const sidebar = document.getElementById('sidebar');
    const mobileMenuBtn = document.getElementById('mobile-menu-button');

    mobileMenuBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        sidebar.classList.toggle('translate-x-full');
    });

    document.addEventListener('click', (e) => {
        if (!sidebar.contains(e.target) && window.innerWidth < 1024) {
            sidebar.classList.add('translate-x-full');
        }
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: "حذف الخدمة سيؤدي لحذف جميع متطلباتها من قاعدة البيانات!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'نعم، احذف الآن',
            cancelButtonText: 'تراجع'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `view_services.php?delete_id=${id}`;
            }
        })
    }

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('status') === 'deleted') {
        Swal.fire({
            icon: 'success',
            title: 'تم الحذف',
            text: 'تمت إزالة الخدمة بنجاح.',
            showConfirmButton: false,
            timer: 1500,
            toast: true,
            position: 'top-end'
        });
    }
</script>

</body>
</html>