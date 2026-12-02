<?php
require_once(__DIR__ . "/../db.php");
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// 1. معالجة العمليات (حذف نهائي أو استعادة)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    if ($_GET['action'] == 'delete') {
        // حذف نهائي من الأرشيف
        mysqli_query($conn, "DELETE FROM bookings_archive WHERE id = $id");
        header("Location: archived_bookings.php?status=deleted");
        exit;
    } 
    elseif ($_GET['action'] == 'restore') {
        // استعادة إلى الجدول الرئيسي مع تضمين كافة الأعمدة (service_id و desc)
        $restore_query = "INSERT INTO bookings (id, trip_id, service_id, full_name, phone, email, files, `desc`, booking_date, state)
                          SELECT id, trip_id, service_id, full_name, phone, email, files, `desc`, booking_date, state 
                          FROM bookings_archive WHERE id = $id";
        
        if (mysqli_query($conn, $restore_query)) {
            mysqli_query($conn, "DELETE FROM bookings_archive WHERE id = $id");
            header("Location: archived_bookings.php?status=restored");
            exit;
        } else {
            echo "خطأ في الاستعادة: " . mysqli_error($conn);
        }
    }
}

// 2. جلب البيانات من جدول الأرشيف مع ربط الجداول لعرض المسميات
$query = "SELECT bookings_archive.*, trips.title AS trip_title, services.name AS service_name 
          FROM bookings_archive 
          LEFT JOIN trips ON bookings_archive.trip_id = trips.id 
          LEFT JOIN services ON bookings_archive.service_id = services.id
          ORDER BY booking_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أرشيف الحجوزات</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-slate-50 p-2 md:p-6">

    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 border-r-4 border-red-500 pr-4">أرشيف الحجوزات</h1>
                <p class="text-gray-500 text-sm mt-1">عرض كافة الطلبات التي تمت أرشفتها مسبقاً</p>
            </div>
            <a href="bookings.php" class="bg-gray-800 text-white px-5 py-2 rounded-xl text-sm hover:bg-gray-700 transition flex items-center gap-2">
                <i class="fas fa-arrow-right"></i> العودة للحجوزات الحالية
            </a>
        </div>

        <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-white text-sm">
                            <th class="p-4">العميل والطلب</th>
                            <th class="p-4">بيانات الاتصال</th>
                            <th class="p-4">تفاصيل الحجز</th>
                            <th class="p-4">تاريخ الأرشفة</th>
                            <th class="p-4">الملفات</th>
                            <th class="p-4 text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="hover:bg-red-50/30 transition">
                                <td class="p-4">
                                    <div class="font-bold text-gray-700"><?= htmlspecialchars($row['full_name']) ?></div>
                                    <?php if(!empty($row['trip_title'])): ?>
                                        <div class="text-[10px] text-blue-600 font-bold italic mt-1">رحلة: <?= htmlspecialchars($row['trip_title']) ?></div>
                                    <?php elseif(!empty($row['service_name'])): ?>
                                        <div class="text-[10px] text-orange-600 font-bold italic mt-1">خدمة: <?= htmlspecialchars($row['service_name']) ?></div>
                                    <?php endif; ?>
                                </td>
                                
                                <td class="p-4 text-sm">
                                    <div class="flex flex-col">
                                        <span class="text-blue-600"><?= $row['phone'] ?></span>
                                        <span class="text-gray-400 text-xs"><?= $row['email'] ?></span>
                                    </div>
                                </td>

                                <td class="p-4">
                                    <div class="text-[11px] text-gray-600 bg-gray-50 p-2 rounded border border-dashed border-gray-200">
                                        <?php 
                                        if(!empty($row['desc'])) {
                                            $details = explode(';', $row['desc']);
                                            foreach($details as $detail) {
                                                if(trim($detail) != "") echo "<div>• " . htmlspecialchars(trim($detail)) . "</div>";
                                            }
                                        } else { echo "لا توجد تفاصيل"; }
                                        ?>
                                    </div>
                                </td>

                                <td class="p-4 text-xs text-gray-500">
                                    <?= date('Y-m-d H:i', strtotime($row['booking_date'])) ?>
                                </td>

                                <td class="p-4">
                                    <div class="flex flex-wrap gap-1">
                                        <?php 
                                        if(!empty($row['files'])) {
                                            $files = explode(';', $row['files']);
                                            foreach($files as $path) {
                                                echo "<a href='../".trim($path)."' target='_blank' class='text-gray-400 hover:text-blue-600 transition' title='معاينة'>
                                                        <i class='fas fa-file-alt'></i>
                                                      </a>";
                                            }
                                        } else { echo "--"; }
                                        ?>
                                    </div>
                                </td>

                                <td class="p-4">
                                    <div class="flex justify-center gap-2">
                                        <button onclick="confirmAction(<?= $row['id'] ?>, 'restore')" 
                                                class="bg-blue-100 text-blue-600 p-2 rounded-lg hover:bg-blue-600 hover:text-white transition shadow-sm" title="استعادة">
                                            <i class="fas fa-undo"></i>
                                        </button>

                                        <button onclick="confirmAction(<?= $row['id'] ?>, 'delete')" 
                                                class="bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-600 hover:text-white transition shadow-sm" title="حذف نهائي">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="p-10 text-center text-gray-400 italic">الأرشيف فارغ حالياً</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    function confirmAction(id, type) {
        const isDelete = type === 'delete';
        Swal.fire({
            title: isDelete ? 'حذف نهائي؟' : 'استعادة الطلب؟',
            text: isDelete ? 'لن يمكنك استعادة هذه البيانات مرة أخرى!' : 'سيتم إعادة هذا الطلب إلى قائمة الحجوزات النشطة',
            icon: isDelete ? 'warning' : 'question',
            showCancelButton: true,
            confirmButtonColor: isDelete ? '#ef4444' : '#3b82f6',
            cancelButtonColor: '#6b7280',
            confirmButtonText: isDelete ? 'نعم، احذف للأبد' : 'نعم، استعادة',
            cancelButtonText: 'إلغاء'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `archived_bookings.php?action=${type}&id=${id}`;
            }
        });
    }

    const params = new URLSearchParams(window.location.search);
    if(params.has('status')) {
        const s = params.get('status');
        Swal.fire({
            icon: 'success',
            title: s === 'deleted' ? 'تم الحذف النهائي' : 'تم استعادة الطلب بنجاح',
            showConfirmButton: false,
            timer: 2000
        });
    }
    </script>
</body>
</html>