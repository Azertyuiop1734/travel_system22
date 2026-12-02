<?php 
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
require_once(__DIR__ . "/../db.php");

$current_page = basename($_SERVER['PHP_SELF']);

// 1. منطق حذف وجهة
if (isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $sql = "DELETE FROM destinations WHERE id = '$id'";
    if (mysqli_query($conn, $sql)) {
        header("Location: destination.php?status=deleted");
        exit;
    }
}

// 2. منطق إضافة وجهة جديدة
if (isset($_POST['add_destination'])) {
    $name = mysqli_real_escape_string($conn, $_POST['destination_name']);
    if (!empty($name)) {
        $sql = "INSERT INTO destinations (name) VALUES ('$name')";
        mysqli_query($conn, $sql);
        header("Location: destination.php?status=added");
        exit;
    }
}

// جلب الوجهات من القاعدة
$result = mysqli_query($conn, "SELECT * FROM destinations ORDER BY id DESC");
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
    <title>إدارة الوجهات السياحية</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        <span class="font-bold text-blue-600">لوحة التحكم</span>
    </div>
    <button id="mobile-menu-button" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
        <i class="fas fa-bars text-2xl"></i>
    </button>
</header>

<aside id="sidebar" class="fixed inset-y-0 right-0 z-[60] w-64 bg-white border-l border-gray-200 transition-transform transform translate-x-full lg:translate-x-0 lg:static lg:inset-0 shadow-2xl lg:shadow-none">
    <div class="flex flex-col h-full">
        <div class="flex flex-col items-center justify-center py-8 border-b">
            <img src="../images/logo1.jpg" alt="Logo" class="h-16 w-16 mb-2 rounded-xl shadow-sm object-cover">
            <h1 class="text-xl font-extrabold text-blue-600"> Sweet Travel</h1>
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

<main class="flex-1 h-screen overflow-y-auto bg-gray-50">
    <div class="max-w-4xl mx-auto p-4 md:p-8">
        
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 border-r-4 border-blue-600 pr-4 uppercase tracking-wide">إدارة الوجهات السياحية</h1>
            <p class="text-gray-500 text-sm mt-2 mr-4">يمكنك إضافة أو حذف الوجهات التي تظهر للعملاء في نموذج الحجز.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-10">
            <h2 class="text-lg font-bold mb-4 text-blue-600 flex items-center gap-2">
                <i class="fas fa-plus-circle"></i> إضافة وجهة جديدة
            </h2>
            <form action="" method="POST" class="flex flex-col md:flex-row gap-4">
                <input type="text" name="destination_name" placeholder="مثال: تركيا، السعودية، دبي..." 
                       class="flex-1 px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all bg-gray-50 focus:bg-white" required>
                <button type="submit" name="add_destination" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl transition shadow-lg shadow-blue-100 font-bold flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> حفظ الوجهة
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-gray-800 text-white text-sm">
                        <th class="p-4 font-semibold">المعرف (ID)</th>
                        <th class="p-4 font-semibold">اسم الوجهة</th>
                        <th class="p-4 text-center font-semibold">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="hover:bg-blue-50/40 transition group">
                            <td class="p-4 text-gray-400 font-mono text-sm">#<?php echo $row['id']; ?></td>
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-blue-500 text-xs">
                                        <i class="fas fa-globe"></i>
                                    </div>
                                    <span class="font-bold text-gray-700 text-lg"><?php echo $row['name']; ?></span>
                                </div>
                            </td>
                            <td class="p-4 text-center">
                                <button onclick="confirmDelete(<?php echo $row['id']; ?>, '<?php echo $row['name']; ?>')" 
                                        class="bg-red-50 text-red-500 w-10 h-10 rounded-xl hover:bg-red-500 hover:text-white transition-all inline-flex items-center justify-center shadow-sm">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="p-12 text-center text-gray-400">
                                <i class="fas fa-map-marked-alt text-5xl mb-4 opacity-20"></i>
                                <p class="text-lg">لا توجد وجهات مضافة حالياً.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script>
    // التحكم في السايدبار للجوال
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

    // دالة تأكيد الحذف
    function confirmDelete(id, name) {
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: `سيتم حذف الوجهة (${name}) وكل الخدمات المرتبطة بها قد تتأثر!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'نعم، احذف الآن',
            cancelButtonText: 'إلغاء',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'destination.php?delete_id=' + id;
            }
        })
    }

    // تنبيهات النجاح
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('status')) {
        const status = urlParams.get('status');
        if (status === 'deleted') {
            Swal.fire({ icon: 'success', title: 'تم الحذف!', showConfirmButton: false, timer: 1500, toast: true, position: 'top-end' });
        } else if (status === 'added') {
            Swal.fire({ icon: 'success', title: 'تمت الإضافة بنجاح', showConfirmButton: false, timer: 1500, toast: true, position: 'top-end' });
        }
    }
</script>

</body>
</html>