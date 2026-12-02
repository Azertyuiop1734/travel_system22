<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
require_once(__DIR__ . "/../db.php");

$current_page = basename($_SERVER['PHP_SELF']);

// جلب الوجهات
$destinations = $conn->query("SELECT * FROM destinations");

// جلب الخدمات التي نوعها "رحلة منضمة" فقط
$services_list = $conn->query("SELECT * FROM services WHERE type = 'رحلة منضمة'");

$status = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title    = $_POST['title'] ?? '';
    $desc     = $_POST['description'] ?? '';
    $price    = $_POST['price'] ?? 0;
    $start    = $_POST['start_date'] ?? '';
    $end      = $_POST['end_date'] ?? '';
    $dest     = $_POST['destination_id'] ?? '';
    $req_ar   = $_POST['required_files_ar'] ?? '';
    $req_fr   = $_POST['required_files_fr'] ?? '';
    $req_en   = $_POST['required_files_en'] ?? '';

    $uploaded_images = [];
    $dir = __DIR__ . "/../uploads/";
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    if (isset($_FILES['images'])) {
        foreach ($_FILES['images']['name'] as $key => $name) {
            $tmp_name = $_FILES['images']['tmp_name'][$key];
            $error    = $_FILES['images']['error'][$key];
            if ($error === 0 && !empty($tmp_name)) {
                $ext = pathinfo($name, PATHINFO_EXTENSION);
                $newName = time() . rand(1000, 9999) . "." . $ext;
                if (move_uploaded_file($tmp_name, $dir . $newName)) {
                    $uploaded_images[] = "uploads/" . $newName;
                }
            }
        }
    }

    $imgs = implode(";", $uploaded_images);
    $stmt = $conn->prepare("INSERT INTO trips (title, description, price, start_date, end_date, destination_id, required_files_ar, required_files_fr, required_files_en, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdssissss", $title, $desc, $price, $start, $end, $dest, $req_ar, $req_fr, $req_en, $imgs);
    
    if ($stmt->execute()) {
        $status = 'success';
        $message = 'تمت إضافة الرحلة بنجاح!';
    } else {
        $status = 'error';
        $message = 'حدث خطأ أثناء الإضافة: ' . $conn->error;
    }
}

// معالج AJAX لجلب الوثائق
if (isset($_GET['get_docs_for_service'])) {
    $s_id = intval($_GET['get_docs_for_service']);
    $res = $conn->query("SELECT * FROM required_documents WHERE service_id = $s_id");
    
    $docs = ['ar' => [], 'fr' => [], 'en' => []];
    while($row = $res->fetch_assoc()){
        $docs['ar'][] = $row['document_name_ar'] ?? $row['document_name'];
        $docs['fr'][] = $row['document_name_fr'] ?? '';
        $docs['en'][] = $row['document_name_en'] ?? '';
    }
    
    header('Content-Type: application/json');
    echo json_encode([
        'ar' => implode(" ; ", $docs['ar']),
        'fr' => implode(" ; ", $docs['fr']),
        'en' => implode(" ; ", $docs['en'])
    ]);
    exit;
}

// جلب عدد الرسائل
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
    <title>إضافة رحلة جديدة</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; background-color: #f8fafc; }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .sidebar-active { background-color: #eff6ff; color: #1d4ed8; border-left: 4px solid #1d4ed8; font-weight: bold; }
    </style>
    <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
</head>

<body class="flex flex-col lg:flex-row min-h-screen">
    <div class="fixed top-1 right-4 md:right-8 z-[50]">
        <a href="javascript:history.back()" class="flex items-center gap-2 group bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2.5 rounded-2xl shadow-xl hover:bg-blue-600 transition-all active:scale-90">
            <div class="flex items-center justify-center w-8 h-8 rounded-xl bg-blue-600 text-white shadow-lg group-hover:bg-white group-hover:text-blue-600 transition-colors">
                <i class="fa-solid fa-arrow-right text-sm"></i>
            </div>
            <span class="text-white font-bold text-sm hidden sm:block">العودة للخلف</span>
        </a>
    </div>

    <aside id="sidebar" class="fixed inset-y-0 right-0 z-[60] w-64 bg-white border-l border-gray-200 lg:static lg:inset-0 shadow-2xl lg:shadow-none">
        <div class="flex flex-col h-full overflow-y-auto">
            <div class="flex flex-col items-center justify-center py-8 border-b">
                <img src="../images/logo1.jpg" alt="Logo" class="h-16 w-16 mb-3 rounded-xl shadow-md object-cover">
                <span class="text-xl font-extrabold text-blue-600">Sweet Travel</span>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="home_page.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl <?= ($current_page == 'home_page.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                    <i class="fas fa-th-large ml-3 w-5 text-center"></i><span>الرئيسية</span>
                </a>
                <a href="messages.php" class="flex items-center justify-between px-4 py-3 text-gray-700 rounded-xl <?= ($current_page == 'messages.php') ? 'sidebar-active bg-blue-50 text-blue-600' : 'hover:bg-gray-100' ?>">
                    <div class="flex items-center">
                        <i class="fas fa-envelope-open-text ml-3 w-5 text-center text-lg"></i>
                        <span class="font-bold text-sm">رسائل العملاء</span>
                    </div>
                    <?php if ($message_count > 0): ?>
                        <span class="flex items-center justify-center bg-blue-600 text-white text-[10px] font-bold h-5 min-w-[20px] px-1.5 rounded-full animate-pulse"><?php echo $message_count; ?></span>
                    <?php endif; ?>
                </a>
                <a href="trips.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl <?= ($current_page == 'trips.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                    <i class="fas fa-plane ml-3 w-5 text-center"></i><span>الرحلات و الخدمات</span>
                </a>
                <a href="admin.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl <?= ($current_page == 'admin.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                    <i class="fas fa-plus-circle ml-3 w-5 text-center"></i><span>إضافة رحلة </span>
                </a>
                <a href="flight_trips_bookings.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl <?= ($current_page == 'flight_trips_bookings.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                    <i class="fas fa-ticket-alt ml-3 w-5 text-center"></i><span> حجوزات التذاكر </span>
                </a>
                <a href="bookings.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl <?= ($current_page == 'bookings.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                    <i class="fas fa-ticket-alt ml-3 w-5 text-center"></i><span>حجوزات الخدمات</span>
                </a>
                <a href="view_services.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl <?= ($current_page == 'view_services.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                    <i class="fas fa-file-signature ml-3 w-5 text-center"></i><span>أنواع الخدمات</span>
                </a>
                <a href="add_service.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl <?= ($current_page == 'add_service.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                    <i class="fas fa-concierge-bell ml-3 w-5 text-center"></i><span>إضافة خدمة</span>
                </a>
                <a href="destination.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl <?= ($current_page == 'destination.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                    <i class="fas fa-map-marked-alt ml-3 w-5 text-center"></i><span>إضافة وجهة</span>
                </a>
            </nav>
            <div class="p-4 border-t">
                <a href="logout.php" class="flex items-center px-4 py-3 text-red-600 rounded-xl hover:bg-red-50 transition-all font-bold">
                    <i class="fas fa-sign-out-alt ml-3 w-5 text-center"></i><span>تسجيل الخروج</span>
                </a>
            </div>
        </div>
    </aside>

    <main class="flex-1 h-screen overflow-y-auto p-4 md:p-8">
        <div class="max-w-4xl mx-auto">
            <div class="glass-card shadow-xl rounded-2xl overflow-hidden border border-gray-100 mb-10">
                <div class="bg-blue-600 p-6 text-white text-center">
                    <h3 class="text-2xl font-bold flex justify-center items-center gap-2">
                        <i class="fas fa-plane-departure"></i> إضافة رحلة سياحية جديدة
                    </h3>
                </div>

                <form method="POST" enctype="multipart/form-data" id="tripForm" class="p-6 md:p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-bold mb-2">عنوان الرحلة</label>
                        <input type="text" name="title" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="مثال: رحلة استكشاف جبال الألب">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-bold mb-2">وصف البرنامج السياحي</label>
                        <textarea name="description" rows="4" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="اكتب تفاصيل البرنامج..."></textarea>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">السعر (دج)</label>
                        <input type="number" step="0.01" name="price" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">الوجهة</label>
                        <select name="destination_id" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                            <option value="">اختر الوجهة</option>
                            <?php $destinations->data_seek(0); while ($d = $destinations->fetch_assoc()): ?>
                                <option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="md:col-span-2 bg-blue-50 p-4 rounded-xl border border-blue-100">
                        <label class="block text-blue-800 font-bold mb-2">تعبئة الوثائق من نوع خدمة جاهز</label>
                        <select id="service_selector" class="w-full px-4 py-3 rounded-lg border border-blue-200 focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                            <option value="">-- اختر نوع خدمة لجلب وثائقه --</option>
                            <?php $services_list->data_seek(0); while ($s = $services_list->fetch_assoc()): ?>
                                <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="md:col-span-2 space-y-4 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                        <h3 class="font-bold text-gray-700 border-r-4 border-blue-500 pr-3">الوثائق المطلوبة (3 لغات)</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-blue-600 mb-1">بالعربية (AR)</label>
                                <textarea id="required_files_ar" name="required_files_ar" rows="3" class="w-full px-3 py-2 border rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-red-600 mb-1">بالفرنسية (FR)</label>
                                <textarea id="required_files_fr" name="required_files_fr" rows="3" dir="ltr" class="w-full px-3 py-2 border rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-500"></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-green-600 mb-1">بالإنجليزية (EN)</label>
                                <textarea id="required_files_en" name="required_files_en" rows="3" dir="ltr" class="w-full px-3 py-2 border rounded-xl text-sm outline-none focus:ring-2 focus:ring-green-500"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-bold mb-2">صور المعرض</label>
                        <input type="file" id="imageInput" multiple accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                    </div>

                    <div class="md:col-span-2 grid grid-cols-4 md:grid-cols-6 gap-4" id="preview"></div>

                    <div class="md:col-span-2 pt-6 flex gap-4">
                        <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 transition flex items-center justify-center gap-2">
                            <i class="fas fa-check-circle"></i> نشر الرحلة الآن
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        const serviceSelector = document.getElementById('service_selector');
        const imageInput = document.getElementById('imageInput');
        const preview = document.getElementById('preview');
        const form = document.getElementById('tripForm');
        let allFiles = [];

        // 1. جلب الوثائق تلقائياً عند تغيير الخدمة
        serviceSelector.addEventListener('change', function() {
            const serviceId = this.value;
            if (serviceId) {
                fetch(`?get_docs_for_service=${serviceId}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('required_files_ar').value = data.ar;
                        document.getElementById('required_files_fr').value = data.fr;
                        document.getElementById('required_files_en').value = data.en;
                    })
                    .catch(err => console.error('Error fetching docs:', err));
            }
        });

        // 2. مراقبة اختيار الصور وعرضها فوراً
        imageInput.addEventListener('change', function() {
            const files = Array.from(this.files);
            files.forEach(file => {
                allFiles.push(file);
            });
            renderPreview();
            this.value = ''; // تصفير الحقل للسماح بإضافة المزيد
        });

        // 3. دالة رسم الصور في المعاينة
        function renderPreview() {
            preview.innerHTML = '';
            allFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = e => {
                    const div = document.createElement('div');
                    div.className = 'relative h-24 w-full group';
                    div.innerHTML = `
                        <img src="${e.target.result}" class="h-full w-full object-cover rounded-lg shadow-md border border-gray-200">
                        <button type="button" onclick="removeImage(${index})" class="absolute -top-2 -left-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center shadow-lg hover:bg-red-700 transition-colors">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                    `;
                    preview.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        }

        // 4. دالة حذف صورة من المعاينة
        window.removeImage = function(index) {
            allFiles.splice(index, 1);
            renderPreview();
        };

        // 5. عند الإرسال: ربط المصفوفة بالحقل المخفي
        form.addEventListener('submit', function(e) {
            const dataTransfer = new DataTransfer();
            allFiles.forEach(file => dataTransfer.items.add(file));
            
            // إنشاء input مخفي يحمل كل الصور
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'file';
            hiddenInput.name = 'images[]';
            hiddenInput.multiple = true;
            hiddenInput.files = dataTransfer.files;
            hiddenInput.classList.add('hidden');
            form.appendChild(hiddenInput);
        });

        // SweetAlert
        <?php if ($status): ?>
            Swal.fire({
                title: '<?= $status == "success" ? "تم بنجاح" : "عذراً" ?>',
                text: '<?= $message ?>',
                icon: '<?= $status ?>',
                confirmButtonText: 'حسناً'
            });
        <?php endif; ?>
    </script>
</body>
</html>