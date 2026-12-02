<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
require_once(__DIR__ . "/../db.php");

$current_page = basename($_SERVER['PHP_SELF']);

// 1. معالجة العمليات (قبول، أرشفة، أو رفض)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    if ($_GET['action'] == 'accept') {
        mysqli_query($conn, "UPDATE bookings SET state = 'Accepted', rejection_reason = NULL WHERE id = $id");
        header("Location: bookings.php?status=success");
        exit;
    } 
    elseif ($_GET['action'] == 'reject' && isset($_GET['reason'])) {
        $reason = mysqli_real_escape_string($conn, $_GET['reason']);
        mysqli_query($conn, "UPDATE bookings SET state = 'Rejected', rejection_reason = '$reason' WHERE id = $id");
        header("Location: bookings.php?status=rejected");
        exit;
    }
    elseif ($_GET['action'] == 'archive') {
        // تحديث استعلام الأرشفة ليشمل عمود desc و service_id
        $move_query = "INSERT INTO bookings_archive (id, trip_id, full_name, phone, email, files, booking_date, state, rejection_reason, `desc`)
                       SELECT id, trip_id, full_name, phone, email, files, booking_date, state, rejection_reason, `desc` 
                       FROM bookings WHERE id = $id";
        
        if (mysqli_query($conn, $move_query)) {
            mysqli_query($conn, "DELETE FROM bookings WHERE id = $id");
            header("Location: bookings.php?status=archived");
            exit;
        }
    }
}

// 2. تحديث الاستعلام لجلب اسم الخدمة وعنوان الرحلة
$query = "SELECT bookings.*, trips.title AS trip_title, services.name AS service_name, services.type AS service_type
          FROM bookings 
          LEFT JOIN trips ON bookings.trip_id = trips.id 
          LEFT JOIN services ON bookings.service_id = services.id
          ORDER BY bookings.booking_date DESC";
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
    <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الحجوزات</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Cairo', sans-serif; }
        .sidebar-active { background-color: #eff6ff; color: #1d4ed8; border-left: 4px solid #1d4ed8; font-weight: bold; }
    </style>
</head>
<body class="bg-gray-100 flex flex-col lg:flex-row min-h-screen">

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
              <a href="flight_trips_bookings.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl transition-all ">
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
    </div>
</aside>

<main class="flex-1 h-screen overflow-y-auto">
    <div class="max-w-7xl mx-auto p-4 md:p-8">
        
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 border-r-4 border-blue-600 pr-4">إدارة الحجوزات</h1>
            <span class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg text-sm font-bold">
                إجمالي الطلبات: <?= mysqli_num_rows($result) ?>
            </span>
        </div>

        <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-800 text-white text-sm">
                            <th class="p-4">العميل والخدمة</th>
                            <th class="p-4">بيانات الاتصال</th>
                            <th class="p-4">تفاصيل الحجز</th> 
                            <th class="p-4">الملفات</th> 
                            <th class="p-4">الحالة</th>
                            <th class="p-4 text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4">
                             <div class="font-bold text-gray-800"><?= htmlspecialchars($row['full_name']) ?></div>

<?php if(!empty($row['trip_title'])): ?>
    <div class="text-xs text-[#48D1CC] font-bold mt-1">
        <i class="fas fa-plane-departure ml-1"></i> رحلة: <?= htmlspecialchars($row['trip_title']) ?>
    </div>

<?php elseif(!empty($row['service_name'])): ?>
    <div class="text-xs text-orange-600 font-bold mt-1">
        <i class="fas fa-concierge-bell ml-1"></i> خدمة: <?= htmlspecialchars($row['service_name']) ?> (<?= htmlspecialchars($row['service_type']) ?>)
    </div>

<?php else: ?>
    <div class="text-xs text-purple-600 font-bold mt-1">
        <i class="fas fa-file-signature ml-1"></i> دعوة قنصلية
    </div>
<?php endif; ?>
                            </td>
                            
                            <td class="p-4 text-sm">
                                <div class="flex flex-col">
                                    <span class="text-blue-600 font-semibold"><?= $row['phone'] ?></span>
                                    <span class="text-gray-400 text-xs"><?= $row['email'] ?></span>
                                </div>
                            </td>

                            <td class="p-4 text-xs">
                                <div class="bg-gray-50 p-2 rounded-lg border border-gray-100 max-w-xs">
                                    <?php 
                                    if(!empty($row['desc'])) {
                                        $details = explode(';', $row['desc']);
                                        foreach($details as $detail) {
                                            if(trim($detail) != "") {
                                                echo "<div class='mb-1 last:mb-0'><i class='fas fa-info-circle text-gray-400 ml-1'></i> " . htmlspecialchars(trim($detail)) . "</div>";
                                            }
                                        }
                                    } else {
                                        echo "<span class='text-gray-400'>لا توجد تفاصيل إضافية</span>";
                                    }
                                    ?>
                                </div>
                            </td>

                            <td class="p-4">
                                <div class="flex flex-wrap gap-2">
                                    <?php 
                                    if(!empty($row['files'])) {
                                        $files = explode(';', $row['files']);
                                        foreach($files as $filePath) {
                                            $filePath = trim($filePath);
                                            if(!empty($filePath)) {
                                                echo "<a href='../$filePath' target='_blank' class='w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm'>
                                                        <i class='fas fa-file-download text-xs'></i>
                                                      </a>";
                                            }
                                        }
                                    } else {
                                        echo "<span class='text-gray-300 text-xs'>لا ملفات</span>";
                                    }
                                    ?>
                                </div>
                            </td>

                            <td class="p-4">
                                <?php 
                                $statusClasses = [
                                    'Accepted' => 'bg-green-100 text-green-700',
                                    'Rejected' => 'bg-red-100 text-red-700',
                                    'InProcess' => 'bg-yellow-100 text-yellow-700'
                                ];
                                $statusLabels = ['Accepted' => 'مقبول', 'Rejected' => 'مرفوض', 'InProcess' => 'قيد المعالجة'];
                                $currentStatus = $row['state'] ?? 'InProcess';
                                ?>
                                <span class="<?= $statusClasses[$currentStatus] ?> px-3 py-1 rounded-full text-[11px] font-bold">
                                    <?= $statusLabels[$currentStatus] ?>
                                </span>
                                <?php if($currentStatus == 'Rejected'): ?>
                                    <div class="text-[10px] text-red-500 mt-1 truncate max-w-[150px]" title="<?= htmlspecialchars($row['rejection_reason']) ?>">
                                        السبب: <?= htmlspecialchars($row['rejection_reason']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td class="p-4">
                                <div class="flex justify-center gap-2">
                                    <?php if($row['state'] != 'Accepted'): ?>
                                        <button onclick="showAlert(<?= $row['id'] ?>, 'accept')" class="bg-green-500 text-white p-2 rounded-lg hover:bg-green-600 transition shadow-sm">
                                            <i class="fas fa-check text-xs"></i>
                                        </button>
                                    <?php endif; ?>

                                    <?php if($row['state'] != 'Rejected'): ?>
                                        <button onclick="showRejectModal(<?= $row['id'] ?>)" class="bg-orange-500 text-white p-2 rounded-lg hover:bg-orange-600 transition shadow-sm">
                                            <i class="fas fa-times text-xs"></i>
                                        </button>
                                    <?php endif; ?>

                                    <button onclick="showAlert(<?= $row['id'] ?>, 'archive')" class="bg-gray-600 text-white p-2 rounded-lg hover:bg-gray-700 transition shadow-sm">
                                        <i class="fas fa-box-archive text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script>
    // ... (Your original script functions: showAlert, showRejectModal, etc. remain the same) ...
    function showRejectModal(id) {
        Swal.fire({
            title: 'رفض الحجز',
            text: 'يرجى توضيح سبب الرفض:',
            input: 'textarea',
            inputPlaceholder: 'اكتب السبب هنا...',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f97316',
            confirmButtonText: 'تأكيد الرفض',
            cancelButtonText: 'تراجع'
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                window.location.href = `bookings.php?action=reject&id=${id}&reason=${encodeURIComponent(result.value)}`;
            }
        });
    }

    function showAlert(id, type) {
        const isAccept = type === 'accept';
        Swal.fire({
            title: isAccept ? 'تأكيد قبول الطلب؟' : 'نقل الطلب للأرشيف؟',
            icon: isAccept ? 'question' : 'warning',
            showCancelButton: true,
            confirmButtonColor: isAccept ? '#22c55e' : '#4b5563',
            confirmButtonText: isAccept ? 'نعم، قبول' : 'نعم، أرشفة',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `bookings.php?action=${type}&id=${id}`;
            }
        });
    }
</script>
</body>
</html>