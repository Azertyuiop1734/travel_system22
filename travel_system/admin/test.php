<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
require_once(__DIR__ . "/../db.php");

$current_page = basename($_SERVER['PHP_SELF']);

// 1. معالجة العمليات (قبول، أرشفة، أو رفض) - تعمل على جدول bookings الرئيسي
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // ... (نفس منطق العمليات السابق) ...
}

$query = "
    /* 1. جدول الحجوزات الأساسي (bookings) */
    SELECT 
        b.id, b.full_name, b.phone, b.email, b.files, b.booking_date, b.state, b.rejection_reason, b.`desc`,
        t.title AS main_title, 
        s.name AS sub_title,
        'booking' AS request_type
    FROM bookings b
    LEFT JOIN trips t ON b.trip_id = t.id 
    LEFT JOIN services s ON b.service_id = s.id

    UNION ALL

    /* 2. جدول طلبات إنشاء رحلة (tour_bookings) */
    /* التعديل: استخدمنا booking_date و status و notes كما هي في ملف الـ SQL الخاص بك */
    SELECT 
        tb.id, tb.full_name, tb.phone, tb.email, NULL as files, tb.booking_date, tb.status as state, NULL as rejection_reason, 
        tb.notes as `desc`,
        'طلب إنشاء رحلة' AS main_title,
        tb.tour_type AS sub_title,
        'tour' AS request_type
    FROM tour_bookings tb

    UNION ALL

    /* 3. جدول حجز الطيران (flight_bookings) */
    /* التعديل: لا يوجد عمود passport_copy في هذا الإصدار، استخدمنا NULL مكانه */
    SELECT 
        fb.id, fb.full_name, fb.phone, fb.email, NULL as files, fb.booking_date, fb.status as state, NULL as rejection_reason, 
        fb.notes as `desc`,
        'حجز تذكرة طيران' AS main_title,
        fb.trip_type AS sub_title,
        'flight' AS request_type
    FROM flight_bookings fb

    ORDER BY booking_date DESC, id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الحجوزات الشاملة</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>

<body class="bg-gray-100 min-h-screen">
    <main class="p-4 md:p-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-8 bg-white p-6 rounded-2xl shadow-sm">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 border-r-4 border-blue-600 pr-4">لوحة التحكم الموحدة</h1>
                    <p class="text-gray-500 text-sm mt-1">عرض كافة طلبات (الرحلات، إنشاء الجولات، وتذاكر الطيران)</p>
                </div>
                <div class="flex gap-4">
                    <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-xl text-sm font-bold">
                        إجمالي الطلبات: <?= mysqli_num_rows($result) ?>
                    </span>
                </div>
            </div>

            <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-right">
                        <thead>
                            <tr class="bg-gray-800 text-white text-sm">
                                <th class="p-4">نوع الطلب</th>
                                <th class="p-4">العميل</th>
                                <th class="p-4">بيانات الاتصال</th>
                                <th class="p-4">التفاصيل</th>
                                <th class="p-4">الملفات</th>
                                <th class="p-4">الحالة</th>
                                <th class="p-4 text-center">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-4">
                                        <?php if ($row['request_type'] == 'booking'): ?>
                                            <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-[10px] font-bold">حجز عام / خدمة</span>
                                        <?php elseif ($row['request_type'] == 'tour'): ?>
                                            <span class="bg-orange-100 text-orange-700 px-2 py-1 rounded text-[10px] font-bold">إنشاء رحلة خاصة</span>
                                        <?php else: ?>
                                            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-[10px] font-bold">تذكرة طيران</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="p-4">
                                        <div class="font-bold text-gray-800"><?= htmlspecialchars($row['full_name']) ?></div>
                                        <div class="text-[11px] text-gray-500 italic">
                                            <?= htmlspecialchars($row['main_title'] ?? 'بدون عنوان') ?> 
                                            <?= !empty($row['sub_title']) ? " - " . htmlspecialchars($row['sub_title']) : "" ?>
                                        </div>
                                    </td>

                                    <td class="p-4 text-sm">
                                        <div class="text-blue-600 font-bold"><?= $row['phone'] ?></div>
                                        <div class="text-gray-400 text-xs"><?= $row['email'] ?></div>
                                    </td>

                                    <td class="p-4">
                                        <div class="text-[11px] bg-gray-50 p-2 rounded border border-gray-100 max-w-[200px]">
                                            <?php 
                                            $desc_text = $row['desc'];
                                            echo nl2br(htmlspecialchars($desc_text));
                                            ?>
                                        </div>
                                    </td>

                                    <td class="p-4">
                                        <div class="flex flex-wrap gap-1">
                                            <?php if (!empty($row['files'])): 
                                                $files = explode(';', $row['files']);
                                                foreach ($files as $f): if(trim($f)): ?>
                                                    <a href="../<?= trim($f) ?>" target="_blank" class="w-7 h-7 bg-blue-50 text-blue-600 rounded flex items-center justify-center hover:bg-blue-600 hover:text-white transition">
                                                        <i class="fas fa-image text-[10px]"></i>
                                                    </a>
                                            <?php endif; endforeach; 
                                            else: echo "-"; endif; ?>
                                        </div>
                                    </td>

                                    <td class="p-4 text-xs font-bold">
                                        <?php
                                        $state = $row['state'] ?: 'InProcess';
                                        $colors = ['Accepted' => 'text-green-600', 'Rejected' => 'text-red-600', 'InProcess' => 'text-yellow-600'];
                                        $labels = ['Accepted' => 'مقبول', 'Rejected' => 'مرفوض', 'InProcess' => 'جديد'];
                                        ?>
                                        <span class="<?= $colors[$state] ?>"><?= $labels[$state] ?></span>
                                    </td>

                                    <td class="p-4">
                                        <?php if ($row['request_type'] == 'booking'): ?>
                                        <div class="flex justify-center gap-1">
                                            <button onclick="showAlert(<?= $row['id'] ?>, 'accept')" class="bg-green-500 text-white p-1.5 rounded-md hover:bg-green-600"><i class="fas fa-check text-[10px]"></i></button>
                                            <button onclick="showRejectModal(<?= $row['id'] ?>)" class="bg-orange-500 text-white p-1.5 rounded-md hover:bg-orange-600"><i class="fas fa-times text-[10px]"></i></button>
                                            <button onclick="showAlert(<?= $row['id'] ?>, 'archive')" class="bg-gray-600 text-white p-1.5 rounded-md hover:bg-gray-700"><i class="fas fa-box text-[10px]"></i></button>
                                        </div>
                                        <?php else: ?>
                                            <span class="text-gray-400 text-[10px]">للعرض فقط</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    
    </body>
</html>