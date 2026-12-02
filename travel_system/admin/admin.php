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

// --- التعديل هنا: جلب الخدمات التي نوعها "رحلة منضمة" فقط ---
$services_list = $conn->query("SELECT * FROM services WHERE type = 'رحلة منضمة'");

$status = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ... (بقية كود الحفظ كما هو دون تغيير)
    $title    = $_POST['title'] ?? '';
    $desc     = $_POST['description'] ?? '';
    $price    = $_POST['price'] ?? 0;
    $start    = $_POST['start_date'] ?? '';
    $end      = $_POST['end_date'] ?? '';
    $dest     = $_POST['destination_id'] ?? '';
    $required = $_POST['required_files'] ?? '';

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
    $stmt = $conn->prepare("INSERT INTO trips (title, description, price, start_date, end_date, destination_id, required_files, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdssiss", $title, $desc, $price, $start, $end, $dest, $required, $imgs);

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
    $docs_query = $conn->query("SELECT document_name FROM required_documents WHERE service_id = $s_id");
    $docs = [];
    while ($row = $docs_query->fetch_assoc()) {
        $docs[] = $row['document_name'];
    }
    echo implode(" ; ", $docs);
    exit;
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة رحلة جديدة</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f8fafc;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .sidebar-active {
            background-color: #eff6ff;
            color: #1d4ed8;
            border-left: 4px solid #1d4ed8;
            font-weight: bold;
        }
    </style>
    <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
</head>

<body class="flex flex-col lg:flex-row min-h-screen">
    <div class="fixed top-1 right-4 md:right-8 z-[50] animate-fade-in">
        <a href="javascript:history.back()"
            class="flex items-center gap-2 group bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2.5 rounded-2xl shadow-xl hover:bg-blue-600 hover:border-blue-500 transition-all duration-500 active:scale-90">

            <div class="flex items-center justify-center w-8 h-8 rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-500/30 group-hover:bg-white group-hover:text-blue-600 transition-colors duration-500">
                <i class="fa-solid fa-arrow-right text-sm"></i>
            </div>

            <span class="text-white font-bold text-sm tracking-wide hidden sm:block group-hover:translate-x-1 transition-transform">
                العودة للخلف
            </span>
        </a>
    </div>
    <br><br>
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
                        <input type="text" name="title" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 transition outline-none" placeholder="مثال: رحلة استكشاف جبال الألب">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-bold mb-2">وصف البرنامج السياحي</label>
                        <textarea name="description" rows="4" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="اكتب تفاصيل البرنامج..."></textarea>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">السعر (دج)</label>
                        <input type="number" step="0.01" name="price" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">الوجهة</label>
                        <select name="destination_id" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none appearance-none cursor-pointer bg-white">
                            <option value="">اختر الوجهة</option>
                            <?php while ($d = $destinations->fetch_assoc()): ?>
                                <option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="md:col-span-2 bg-blue-50 p-4 rounded-xl border border-blue-100">
                        <label class="block text-blue-800 font-bold mb-2">تعبئة الوثائق من نوع خدمة جاهز</label>
                        <select id="service_selector" class="w-full px-4 py-3 rounded-lg border border-blue-200 focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                            <option value="">-- اختر نوع خدمة لجلب وثائقه --</option>
                            <?php
                            $services_list->data_seek(0); // إعادة المؤشر للبداية
                            while ($s = $services_list->fetch_assoc()):
                            ?>
                                <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                        <p class="text-xs text-blue-600 mt-2"><i class="fas fa-info-circle ml-1"></i> عند اختيار خدمة، سيتم ملء حقل الوثائق بالأسفل تلقائياً.</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-bold mb-2">الوثائق المطلوبة</label>
                        <textarea id="required_files" name="required_files" rows="2"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none"
                            placeholder="الوثائق ستظهر هنا، ويمكنك التعديل عليها يدوياً أيضاً..."></textarea>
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
        // --- الكود الجديد لجلب الوثائق تلقائياً ---
        const serviceSelector = document.getElementById('service_selector');
        const requiredFilesInput = document.getElementById('required_files');

        serviceSelector.addEventListener('change', function() {
            const serviceId = this.value;
            if (serviceId) {
                // إظهار حالة جاري التحميل
                requiredFilesInput.placeholder = "جاري جلب الوثائق...";

                // استخدام Fetch API لطلب الوثائق من نفس الملف (شرط GET المضاف في الأعلى)
                fetch(`?get_docs_for_service=${serviceId}`)
                    .then(response => response.text())
                    .then(data => {
                        requiredFilesInput.value = data;
                        requiredFilesInput.placeholder = "الوثائق المطلوبة...";
                    })
                    .catch(err => {
                        console.error('Error:', err);
                        Swal.fire('خطأ', 'فشل في جلب الوثائق', 'error');
                    });
            } else {
                requiredFilesInput.value = '';
            }
        });

        // بقية كود المعاينة والرفع الخاص بك...
        let allFiles = [];
        const input = document.getElementById('imageInput');
        const preview = document.getElementById('preview');
        const form = document.getElementById('tripForm');

        input.addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            allFiles = [...allFiles, ...files];
            renderPreview();
            input.value = '';
        });

        function renderPreview() {
            preview.innerHTML = '';
            allFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = e => {
                    const div = document.createElement('div');
                    div.className = 'relative h-20 w-full';
                    div.innerHTML = `<img src="${e.target.result}" class="h-full w-full object-cover rounded-lg shadow-sm">
                             <button type="button" onclick="removeImage(${index})" class="absolute -top-2 -left-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-[10px]"><i class="fas fa-times"></i></button>`;
                    preview.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        }

        function removeImage(index) {
            allFiles.splice(index, 1);
            renderPreview();
        }

        form.addEventListener('submit', function(e) {
            const dataTransfer = new DataTransfer();
            allFiles.forEach(file => dataTransfer.items.add(file));
            const tempInput = document.createElement('input');
            tempInput.type = 'file';
            tempInput.name = 'images[]';
            tempInput.multiple = true;
            tempInput.files = dataTransfer.files;
            tempInput.className = 'hidden';
            form.appendChild(tempInput);
        });

        <?php if ($status): ?>
            Swal.fire({
                title: '<?= $status == "success" ? "تم بنجاح" : "عذراً" ?>',
                text: '<?= $message ?>',
                icon: '<?= $status ?>'
            });
        <?php endif; ?>
    </script>

</body>

</html>