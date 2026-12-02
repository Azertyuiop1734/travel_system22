<?php
session_start();
// التحقق من الجلسة
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once(__DIR__ . "/../db.php");

$current_page = basename($_SERVER['PHP_SELF']);
$message = "";

// --- جلب الوجهات لعرضها في القائمة ---
$destinations_res = mysqli_query($conn, "SELECT id, name FROM destinations ORDER BY name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $destination_id = (int)$_POST['destination_id'];
    // جلب نوع الخدمة المختار
    $service_type = mysqli_real_escape_string($conn, $_POST['service_type']);

    // 1. إدخال الخدمة مع أيدي الوجهة والنوع في جدول services
    $sql_service = "INSERT INTO services (name, destination_id, type) VALUES ('$service_name', $destination_id, '$service_type')";

    if (mysqli_query($conn, $sql_service)) {
        $service_id = mysqli_insert_id($conn);

        // 2. معالجة الوثائق المطلوبة
        // ... داخل كود POST بعد $service_id = mysqli_insert_id($conn);

        if (isset($_POST['doc_names_ar']) && is_array($_POST['doc_names_ar'])) {
            $doc_names_ar = $_POST['doc_names_ar'];
            $doc_descs_ar = $_POST['doc_descs_ar'];
            $doc_names_fr = $_POST['doc_names_fr'];
            $doc_descs_fr = $_POST['doc_descs_fr'];
            $doc_names_en = $_POST['doc_names_en'];
            $doc_descs_en = $_POST['doc_descs_en'];

            foreach ($doc_names_ar as $index => $name_ar) {
                $name_ar = mysqli_real_escape_string($conn, $name_ar);
                $desc_ar = mysqli_real_escape_string($conn, $doc_descs_ar[$index]);

                $name_fr = mysqli_real_escape_string($conn, $doc_names_fr[$index]);
                $desc_fr = mysqli_real_escape_string($conn, $doc_descs_fr[$index]);

                $name_en = mysqli_real_escape_string($conn, $doc_names_en[$index]);
                $desc_en = mysqli_real_escape_string($conn, $doc_descs_en[$index]);

                if (!empty($name_ar)) {
                    $sql_doc = "INSERT INTO required_documents 
                        (document_name_ar, description_ar, document_name_fr, description_fr, document_name_en, description_en, service_id) 
                        VALUES ('$name_ar', '$desc_ar', '$name_fr', '$desc_fr', '$name_en', '$desc_en', $service_id)";
                    mysqli_query($conn, $sql_doc);
                }
            }
        }
        $message = "success";
    } else {
        $message = "error";
    }
}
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
    <title>إضافة خدمة جديدة</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }

        .sidebar-active {
            background-color: #eff6ff;
            color: #1d4ed8;
            border-left: 4px solid #1d4ed8;
            font-weight: bold;
        }

        @keyframes slide-down {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide-down {
            animation: slide-down 0.3s ease-out;
        }
    </style>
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

                    <?php if ($message_count > 0): ?>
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
                    <i class="fas fa-concierge-bell ml-3 w-5 text-center"></i><span>إضافة خدمة</span>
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

    <main class="flex-1 h-screen overflow-y-auto">
        <div class="max-w-4xl mx-auto p-4 md:p-8">

            <div class="mb-8">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 border-r-4 border-blue-600 pr-4">إضافة خدمة جديدة</h1>
                <p class="text-gray-500 text-sm mt-2 mr-4">قم بتحديد الوجهة والمتطلبات اللازمة للخدمة الجديدة.</p>
            </div>

            <form action="" method="POST" class="space-y-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center gap-3 mb-6 text-blue-600">
                        <i class="fas fa-info-circle text-xl"></i>
                        <h2 class="text-lg font-bold">بيانات الخدمة والوجهة</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">اسم الخدمة</label>
                            <input type="text" name="service_name" required placeholder="مثال: تأشيرة سياحية"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all bg-gray-50 focus:bg-white">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">نوع الخدمة</label>
                            <select name="service_type" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all bg-gray-50 focus:bg-white cursor-pointer">
                                <option value="">اختر نوع الخدمة...</option>
                                <option value="طلب فيزة">طلب فيزة</option>
                                <option value="دعوة قنصلية">دعوة قنصلية</option>
                                <option value="رحلة منضمة">رحلة منضمة</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-gray-700 font-semibold mb-2">الوجهة (الدولة)</label>
                            <select name="destination_id" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition-all bg-gray-50 focus:bg-white cursor-pointer">
                                <option value="">اختر الوجهة...</option>
                                <?php while ($dest = mysqli_fetch_assoc($destinations_res)): ?>
                                    <option value="<?= $dest['id'] ?>"><?= htmlspecialchars($dest['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3 text-blue-600">
                            <i class="fas fa-file-alt text-xl"></i>
                            <h2 class="text-lg font-bold">الوثائق والمتطلبات</h2>
                        </div>
                        <button type="button" id="add-doc-btn" class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-600 hover:text-white transition flex items-center gap-2 text-sm font-bold shadow-sm">
                            <i class="fas fa-plus"></i> إضافة وثيقة
                        </button>
                    </div>

                    <div id="docs-container" class="space-y-6">
                        <div class="doc-item p-6 border-2 border-dashed border-gray-100 rounded-2xl bg-gray-50/30 relative group">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-blue-600 uppercase">الوثيقة بالعربية</label>
                                    <input type="text" name="doc_names_ar[]" required placeholder="مثلاً: جواز السفر" class="w-full px-3 py-2 rounded-lg border border-gray-200 outline-none focus:border-blue-400 bg-white">
                                    <input type="text" name="doc_descs_ar[]" placeholder="التفاصيل بالعربية" class="w-full px-3 py-2 rounded-lg border border-gray-200 outline-none focus:border-blue-400 bg-white text-xs">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-red-600 uppercase">Document en Français</label>
                                    <input type="text" name="doc_names_fr[]" placeholder="Ex: Passeport" class="w-full px-3 py-2 rounded-lg border border-gray-200 outline-none focus:border-red-400 bg-white">
                                    <input type="text" name="doc_descs_fr[]" placeholder="Détails en Français" class="w-full px-3 py-2 rounded-lg border border-gray-200 outline-none focus:border-red-400 bg-white text-xs">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-green-600 uppercase">Document in English</label>
                                    <input type="text" name="doc_names_en[]" placeholder="Ex: Passport" class="w-full px-3 py-2 rounded-lg border border-gray-200 outline-none focus:border-green-400 bg-white">
                                    <input type="text" name="doc_descs_en[]" placeholder="Details in English" class="w-full px-3 py-2 rounded-lg border border-gray-200 outline-none focus:border-green-400 bg-white text-xs">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-extrabold py-4 rounded-2xl shadow-lg shadow-blue-200 transition-all flex items-center justify-center gap-3 text-lg">
                    <i class="fas fa-save text-xl"></i> حفظ ونشر الخدمة
                </button>
            </form>
        </div>
    </main>

    <script>
        // التحكم في السايدبار للجوال
        const sidebar = document.getElementById('sidebar');
        const mobileMenuBtn = document.getElementById('mobile-menu-button');
        const overlay = document.getElementById('sidebar-overlay');

        function toggleSidebar() {
            sidebar.classList.toggle('translate-x-full');
            overlay.classList.toggle('hidden');
        }

        if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleSidebar();
        });
        overlay.addEventListener('click', toggleSidebar);

        // منطق إضافة الوثائق ديناميكياً
        const container = document.getElementById('docs-container');
        const addBtn = document.getElementById('add-doc-btn');

        addBtn.addEventListener('click', () => {
            const docHtml = `
    <div class="doc-item p-6 border-2 border-dashed border-gray-100 rounded-2xl bg-gray-50/30 relative animate-slide-down group mt-4">
        <button type="button" onclick="this.parentElement.remove()" class="absolute -left-2 -top-2 bg-white text-red-500 w-8 h-8 rounded-full hover:bg-red-500 hover:text-white transition flex items-center justify-center shadow-md border border-red-100 z-10">
            <i class="fas fa-times"></i>
        </button>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="space-y-2">
                <label class="block text-[10px] font-bold text-blue-600 uppercase">العربية</label>
                <input type="text" name="doc_names_ar[]" required class="w-full px-3 py-2 rounded-lg border border-gray-200 outline-none focus:border-blue-400 bg-white">
                <input type="text" name="doc_descs_ar[]" class="w-full px-3 py-2 rounded-lg border border-gray-200 outline-none focus:border-blue-400 bg-white text-xs">
            </div>
            <div class="space-y-2">
                <label class="block text-[10px] font-bold text-red-600 uppercase">Français</label>
                <input type="text" name="doc_names_fr[]" class="w-full px-3 py-2 rounded-lg border border-gray-200 outline-none focus:border-red-400 bg-white">
                <input type="text" name="doc_descs_fr[]" class="w-full px-3 py-2 rounded-lg border border-gray-200 outline-none focus:border-red-400 bg-white text-xs">
            </div>
            <div class="space-y-2">
                <label class="block text-[10px] font-bold text-green-600 uppercase">English</label>
                <input type="text" name="doc_names_en[]" class="w-full px-3 py-2 rounded-lg border border-gray-200 outline-none focus:border-green-400 bg-white">
                <input type="text" name="doc_descs_en[]" class="w-full px-3 py-2 rounded-lg border border-gray-200 outline-none focus:border-green-400 bg-white text-xs">
            </div>
        </div>
    </div>`;
            container.insertAdjacentHTML('beforeend', docHtml);
        });
      

        // تنبيهات SweetAlert
        <?php if ($message == "success"): ?>
            Swal.fire({
                icon: 'success',
                title: 'تم الحفظ بنجاح',
                text: 'تمت إضافة الخدمة وربطها بالوجهة.',
                showConfirmButton: false,
                timer: 2500
            });
        <?php elseif ($message == "error"): ?>
            Swal.fire({
                icon: 'error',
                title: 'خطأ في الحفظ',
                text: 'تأكد من صحة البيانات المدخلة.'
            });
        <?php endif; ?>
    </script>
</body>

</html>