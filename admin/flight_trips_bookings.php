<?php

// 1. إعدادات الاتصال بقاعدة البيانات
require_once(__DIR__ . "/../db1.php");
// 2. معالجة العمليات (تحديث الحالة أو الأرشفة)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $id = $_POST['id'];

    if ($_POST['action'] === 'update_status') {
        $status = $_POST['status'];
        $reason = $_POST['rejection_reason'] ?? '';
        $stmt = $pdo->prepare("UPDATE flights_trips_bookings SET status = ?, rejection_reason = ? WHERE id = ?");
        $stmt->execute([$status, $reason, $id]);
    } elseif ($_POST['action'] === 'archive') {
        try {
            $pdo->beginTransaction();
            $sql_archive = "INSERT INTO `archive_flights_trips_bookings` 
                            (`full_name`, `contact_info`, `desc`, `booking_date`, `status`, `rejection_reason`, `type`) 
                            SELECT `full_name`, `contact_info`, `desc`, `booking_date`, `status`, `rejection_reason`, `type` 
                            FROM `flights_trips_bookings` WHERE `id` = ?";
            $pdo->prepare($sql_archive)->execute([$id]);
            $pdo->prepare("DELETE FROM `flights_trips_bookings` WHERE `id` = ?")->execute([$id]);
            $pdo->commit();
            header("Location: " . $_SERVER['PHP_SELF'] . "?status=archived");
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack();
            die("خطأ تقني: " . $e->getMessage());
        }
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// 3. جلب البيانات
$bookings = $pdo->query("SELECT * FROM flights_trips_bookings ORDER BY booking_date DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php
require_once(__DIR__ . "/../db.php");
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
    <title>لوحة التحكم | إدارة الحجوزات</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');

        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>
</head>

<body class="bg-[#f8fafc] text-slate-700 pb-20">
    <div class="flex min-h-screen">
  <aside id="sidebar" class="fixed inset-y-0 right-0 z-[60] w-64 bg-white border-l border-gray-200 transition-transform duration-300 transform translate-x-full lg:translate-x-0 lg:static lg:inset-0 shadow-2xl lg:shadow-none">
    <div class="flex flex-col h-full overflow-y-auto">
        <div class="flex flex-col items-center justify-center py-8 border-b">
            <img src="../images/logo1.jpg" alt="Logo" class="h-16 w-16 mb-3 rounded-xl shadow-md object-cover">
            <span class="text-xl font-extrabold text-blue-600">Sweet Travel</span>
        </div>

    <nav class="flex-1 px-4 py-6 space-y-2">
    <?php 
    // تعريف المتغير محلياً لضمان عمل الشروط في كل الصفحات
    $current_script = basename($_SERVER['PHP_SELF']); 
    ?>

    <a href="home_page.php" class="flex items-center px-4 py-3 rounded-xl transition-all <?= ($current_script == 'home_page.php') ? 'bg-blue-50 text-blue-600 shadow-sm border-r-4 border-blue-600' : 'text-gray-700 hover:bg-gray-100' ?>">
        <i class="fas fa-th-large ml-3 w-5 text-center"></i><span>الرئيسية</span>
    </a>

    <a href="messages.php" class="flex items-center justify-between px-4 py-3 rounded-xl transition-all <?= ($current_script == 'messages.php') ? 'bg-blue-50 text-blue-600 shadow-sm border-r-4 border-blue-600' : 'text-gray-700 hover:bg-gray-100' ?>">
        <div class="flex items-center">
            <i class="fas fa-envelope-open-text ml-3 w-5 text-center text-lg"></i>
            <span class="font-bold text-sm">رسائل العملاء</span>
        </div>
        <?php if(isset($message_count) && $message_count > 0): ?>
            <span class="flex items-center justify-center bg-blue-600 text-white text-[10px] font-bold h-5 min-w-[20px] px-1.5 rounded-full shadow-lg animate-pulse">
                <?php echo $message_count; ?>
            </span>
        <?php endif; ?>
    </a>

    <a href="trips.php" class="flex items-center px-4 py-3 rounded-xl transition-all <?= ($current_script == 'trips.php') ? 'bg-blue-50 text-blue-600 shadow-sm border-r-4 border-blue-600' : 'text-gray-700 hover:bg-gray-100' ?>">
        <i class="fas fa-plane ml-3 w-5 text-center"></i><span>الرحلات و الخدمات</span>
    </a>

    <a href="admin.php" class="flex items-center px-4 py-3 rounded-xl transition-all <?= ($current_script == 'admin.php') ? 'bg-blue-50 text-blue-600 shadow-sm border-r-4 border-blue-600' : 'text-gray-700 hover:bg-gray-100' ?>">
        <i class="fas fa-plus-circle ml-3 w-5 text-center"></i><span>إضافة رحلة </span>
    </a>
        
    <a href="flight_trips_bookings.php" class="flex items-center px-4 py-3 rounded-xl transition-all <?= ($current_script == 'flight_trips_bookings.php') ? 'bg-blue-50 text-blue-600 shadow-sm border-r-4 border-blue-600' : 'text-gray-700 hover:bg-gray-100' ?>">
                    <i class="fas fa-ticket-alt ml-3 w-5 text-center"></i><span> حجوزات التداكر و انشاء الرحلات </span>
    </a>

    <a href="bookings.php" class="flex items-center px-4 py-3 rounded-xl transition-all <?= ($current_script == 'bookings.php') ? 'bg-blue-50 text-blue-600 shadow-sm border-r-4 border-blue-600' : 'text-gray-700 hover:bg-gray-100' ?>">
        <i class="fas fa-ticket-alt ml-3 w-5 text-center"></i>
        <span>حجوزات الرحلات والخدمات</span>
    </a>

    <a href="archived_bookings.php" class="flex items-center px-4 py-3 rounded-xl transition-all <?= ($current_script == 'archived_bookings.php') ? 'bg-blue-50 text-blue-600 shadow-sm border-r-4 border-blue-600' : 'text-gray-700 hover:bg-gray-100' ?>">
        <i class="fas fa-archive ml-3 w-5 text-center"></i><span>الأرشيف</span>
    </a>

    <hr class="my-4 border-gray-100">
    <p class="text-[10px] font-bold text-gray-400 px-4 mb-2 uppercase tracking-widest">إدارة متقدمة</p>

    <a href="view_services.php" class="flex items-center px-4 py-3 rounded-xl transition-all <?= ($current_script == 'view_services.php') ? 'bg-blue-50 text-blue-600 shadow-sm border-r-4 border-blue-600' : 'text-gray-700 hover:bg-gray-100' ?>">
        <i class="fas fa-file-signature ml-3 w-5 text-center"></i><span>أنواع الخدمات</span>
    </a>

    <a href="add_service.php" class="flex items-center px-4 py-3 rounded-xl transition-all <?= ($current_script == 'add_service.php') ? 'bg-blue-50 text-blue-600 shadow-sm border-r-4 border-blue-600' : 'text-gray-700 hover:bg-gray-100' ?>">
        <i class="fas fa-concierge-bell ml-3 w-5 text-center"></i><span>إضافة خدمة</span>
    </a>

    <a href="destination.php" class="flex items-center px-4 py-3 rounded-xl transition-all <?= ($current_script == 'destination.php') ? 'bg-blue-50 text-blue-600 shadow-sm border-r-4 border-blue-600' : 'text-gray-700 hover:bg-gray-100' ?>">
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
    <main class="flex-1 w-full">
    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">إدارة الحجوزات</h1>
                <p class="text-slate-500 mt-1">متابعة طلبات تذاكر الطيران والرحلات السياحية</p>
            </div>
            <div class="bg-white p-2 rounded-2xl shadow-sm border border-slate-100 flex gap-4 px-6 py-3 text-sm">
                <span class="flex items-center gap-2"><i class="fas fa-circle text-orange-400 text-[8px]"></i> معلق: <?= count(array_filter($bookings, fn($b) => $b['status'] == 'قيد المعالجة')) ?></span>
                <span class="flex items-center gap-2 border-r pr-4"><i class="fas fa-circle text-green-400 text-[8px]"></i> مقبول: <?= count(array_filter($bookings, fn($b) => $b['status'] == 'مقبول')) ?></span>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="p-6 text-sm font-bold text-slate-500 uppercase tracking-wider">نوع الحجز</th>
                            <th class="p-6 text-sm font-bold text-slate-500 uppercase tracking-wider">المسافر</th>
                            <th class="p-6 text-sm font-bold text-slate-500 uppercase tracking-wider">التفاصيل الفنية</th>
                            <th class="p-6 text-sm font-bold text-slate-500 uppercase tracking-wider text-center">الحالة</th>
                            <th class="p-6 text-sm font-bold text-slate-500 uppercase tracking-wider text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php foreach ($bookings as $row):
                            $isFlight = ($row['type'] === 'flight'); // التحقق من النوع
                        ?>
                            <tr class="hover:bg-slate-50/80 transition-all duration-200 group">
                                <td class="p-6 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center <?= $isFlight ? 'bg-blue-50 text-blue-600' : 'bg-purple-50 text-purple-600' ?>">
                                            <i class="fas <?= $isFlight ? 'fa-ticket-alt' : 'fa-map-marked-alt' ?> text-lg"></i>
                                        </div>
                                        <div>
                                            <span class="block font-bold text-sm <?= $isFlight ? 'text-blue-700' : 'text-purple-700' ?>">
                                                <?= $isFlight ? 'تذكرة طيران' : 'انشاء رحلة  ' ?>
                                            </span>
                                            <span class="text-[10px] text-slate-400 font-mono italic">#<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></span>
                                        </div>
                                    </div>
                                </td>

                                <td class="p-6">
                                    <div class="font-bold text-slate-800"><?= htmlspecialchars($row['full_name']) ?></div>
                                    <div class="flex flex-col text-xs text-slate-500 mt-1 space-y-1">
                                        <span class="flex items-center gap-1"><i class="far fa-envelope text-[10px]"></i> <?= explode(';', $row['contact_info'])[0] ?></span>
                                        <span class="flex items-center gap-1"><i class="fas fa-phone-alt text-[10px]"></i> <?= str_replace('Phone:', '', explode(';', $row['contact_info'])[1] ?? '') ?></span>
                                    </div>
                                </td>

                                <td class="p-6">
                                    <div class="max-w-xs space-y-3">
                                        <div class="flex flex-col gap-1.5 border-r-2 border-blue-100 pr-4">
                                            <?php
                                            // تفكيك النص بناءً على الفاصلة المنقوطة التي وضعتها في كود الإرسال
                                            $details = explode(';', $row['desc']);
                                            foreach ($details as $detail):
                                                if (trim($detail) == "") continue; // تجاهل العناصر الفارغة
                                            ?>
                                                <div class="flex items-start gap-2 group">
                                                    <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-blue-400 group-hover:scale-125 transition-transform"></span>
                                                    <span class="text-[11px] text-slate-600 font-medium leading-tight tracking-wide">
                                                        <?= htmlspecialchars(trim($detail)) ?>
                                                    </span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 bg-slate-50 w-fit px-3 py-1 rounded-full border border-slate-100">
                                            <i class="far fa-calendar-alt text-blue-400"></i>
                                            <span><?= date('Y/m/d | H:i', strtotime($row['booking_date'])) ?></span>
                                        </div>
                                    </div>
                                </td>

                                <td class="p-6 text-center">
                                    <?php
                                    $st = $row['status'];
                                    $theme = $st == 'مقبول' ? 'bg-green-100 text-green-700' : ($st == 'مرفوض' ? 'bg-red-100 text-red-700' : 'bg-orange-100 text-orange-700');
                                    ?>
                                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold <?= $theme ?>">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current ml-2 animate-pulse"></span>
                                        <?= $st ?>
                                    </span>
                                    <?php if (!empty($row['rejection_reason'])): ?>
                                        <p class="text-[10px] text-red-400 mt-1 italic max-w-[120px] mx-auto truncate" title="<?= $row['rejection_reason'] ?>">السبب: <?= $row['rejection_reason'] ?></p>
                                    <?php endif; ?>
                                </td>

                                <td class="p-6">
                                    <div class="flex items-center justify-center gap-3">
                                        <button onclick="openModal(<?= htmlspecialchars(json_encode($row)) ?>)"
                                            class="flex items-center gap-2 px-3 py-2 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm border border-blue-100 font-bold text-xs"
                                            title="تعديل الحالة">
                                            <i class="fas fa-pen-nib"></i>
                                            <span>تحديث</span>
                                        </button>

                                       <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<form id="archive-form-<?= $row['id'] ?>" method="POST" class="inline">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <input type="hidden" name="action" value="archive">
    
    <button type="button" 
            onclick="confirmArchive(<?= $row['id'] ?>)"
            class="flex items-center gap-2 px-3 py-2 rounded-xl bg-slate-50 text-slate-500 hover:bg-slate-800 hover:text-white transition-all shadow-sm border border-slate-200 font-bold text-xs"
            title="أرشفة الحجز">
        <i class="fas fa-box-archive"></i>
        <span>أرشفة</span>
    </button>
</form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="statusModal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-[2.5rem] max-w-md w-full p-10 shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-500 to-blue-300"></div>

            <div class="text-center mb-8">
                <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-tasks text-3xl"></i>
                </div>
                <h2 class="text-2xl font-black text-slate-800 uppercase tracking-wide">تحديث الإجراء</h2>
            </div>

            <form method="POST">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="id" id="modal_id">

                <div class="space-y-6">
                    <div>
                        <label class="block text-[11px] font-black text-slate-400 uppercase mb-2 mr-2">اختيار الحالة النهائية</label>
                        <select name="status" id="modal_status" onchange="toggleReason(this.value)"
                            class="w-full p-4 bg-slate-50 rounded-2xl border-2 border-transparent focus:border-blue-500 focus:bg-white transition-all outline-none font-bold text-slate-700 appearance-none">
                            <option value="قيد المعالجة">قيد المعالجة (معلق)</option>
                            <option value="مقبول">مقبول (تم التأكيد)</option>
                            <option value="مرفوض">مرفوض (إلغاء الطلب)</option>
                        </select>
                    </div>

                    <div id="reason_container" class="hidden animate-in slide-in-from-top-2 duration-300">
                        <label class="block text-[11px] font-black text-red-400 uppercase mb-2 mr-2">توضيح سبب الرفض</label>
                        <textarea name="rejection_reason" id="modal_reason" rows="3"
                            class="w-full p-4 bg-red-50/50 rounded-2xl border-2 border-transparent focus:border-red-400 focus:bg-white outline-none placeholder-red-200 text-sm font-semibold"
                            placeholder="يرجى كتابة سبب الرفض ليكون واضحاً للمسافر..."></textarea>
                    </div>
                </div>

                <div class="mt-10 flex flex-col gap-3">
                    <button type="submit" class="w-full bg-slate-900 text-white font-black py-4 rounded-2xl shadow-xl shadow-slate-200 hover:bg-blue-600 hover:shadow-blue-200 transition-all active:scale-[0.98]">حفظ وتحديث</button>
                    <button type="button" onclick="closeModal()" class="w-full text-slate-400 font-bold py-2 hover:text-slate-600 transition-colors">إغلاق النافذة</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(data) {
            document.getElementById('modal_id').value = data.id;
            document.getElementById('modal_status').value = data.status;
            document.getElementById('modal_reason').value = data.rejection_reason || '';
            toggleReason(data.status);
            document.getElementById('statusModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('statusModal').classList.add('hidden');
        }

        function toggleReason(status) {
            document.getElementById('reason_container').classList.toggle('hidden', status !== 'مرفوض');
        }
    </script>
    <script>
function confirmArchive(id) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: "أرشفة الحجز ستخفيه من اللوحة الرئيسية!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#1e293b', // لون متناسق مع hover:bg-slate-800
        cancelButtonColor: '#f1f5f9',
        confirmButtonText: 'نعم، قم بالأرشفة',
        cancelButtonText: 'إلغاء',
        reverseButtons: true, // لجعل زر التأكيد على اليسار وزر الإلغاء على اليمين بما يتناسب مع العربية
        customClass: {
            cancelButton: 'text-slate-500 border border-slate-200'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // إرسال النموذج برمجياً عند التأكيد
            document.getElementById('archive-form-' + id).submit();
        }
    })
}
</script>
</body>

</html>