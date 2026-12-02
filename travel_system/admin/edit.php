<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
require_once(__DIR__ . "/../db.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// جلب بيانات الرحلة الحالية بما فيها الوصف والوثائق
$res = $conn->query("SELECT * FROM trips WHERE id = $id");
$trip = $res->fetch_assoc();

if (!$trip) {
    die("الرحلة غير موجودة");
}

// معالجة التحديث عند إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $price = (float)$_POST['price'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $description = $conn->real_escape_string($_POST['description']); // حقل الوصف
    $required_files = $conn->real_escape_string($_POST['required_files']); // حقل الوثائق

    $sql = "UPDATE trips SET 
            title = '$title', 
            price = '$price', 
            start_date = '$start_date', 
            end_date = '$end_date',
            description = '$description',
            required_files = '$required_files' 
            WHERE id = $id";

    if ($conn->query($sql)) {
        $success = true;
        // تحديث البيانات المعروضة في النموذج بعد الحفظ مباشرة
        $trip['description'] = $_POST['description'];
        $trip['required_files'] = $_POST['required_files'];
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل رحلة: <?= htmlspecialchars($trip['title']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
     <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
</head>
<body class="bg-gray-100 p-4 md:p-8">

<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden">
    <div class="bg-blue-600 p-6">
        <h1 class="text-2xl font-bold text-white text-center">تعديل بيانات الرحلة</h1>
    </div>

    <form method="POST" class="p-6 space-y-4">
        <div>
            <label class="block text-gray-700 font-bold mb-2">عنوان الرحلة</label>
            <input type="text" name="title" value="<?= htmlspecialchars($trip['title']) ?>" 
                   class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
        </div>

        <div>
            <label class="block text-gray-700 font-bold mb-2">السعر (دج)</label>
            <input type="number" name="price" value="<?= $trip['price'] ?>" 
                   class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">تاريخ البداية</label>
                <input type="date" name="start_date" value="<?= $trip['start_date'] ?>" 
                       class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">تاريخ النهاية</label>
                <input type="date" name="end_date" value="<?= $trip['end_date'] ?>" 
                       class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>
        </div>

        <div>
            <label class="block text-gray-700 font-bold mb-2">وصف الرحلة</label>
            <textarea name="description" rows="4" 
                      class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" 
                      placeholder="اكتب تفاصيل الرحلة هنا..."><?= htmlspecialchars($trip['description'] ?? '') ?></textarea>
        </div>

        <div>
            <label class="block text-gray-700 font-bold mb-2">الوثائق المطلوبة</label>
            <textarea name="required_files" rows="3" 
                      class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" 
                      placeholder="مثال: جواز سفر، 2 صور شمسية، وصل دفع..."><?= htmlspecialchars($trip['required_files'] ?? '') ?></textarea>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit" 
                    class="flex-1 bg-green-500 text-white py-3 rounded-xl font-bold hover:bg-green-600 transition shadow-lg">
                حفظ التعديلات
            </button>
            <a href="trips.php" 
               class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-xl font-bold text-center hover:bg-gray-300 transition">
                إلغاء
            </a>
        </div>
    </form>
</div>

<?php if(isset($success)): ?>
<script>
    Swal.fire({
        title: 'تم التحديث!',
        text: 'تم تعديل بيانات الرحلة بنجاح',
        icon: 'success',
        confirmButtonText: 'حسناً'
    }).then(() => {
        window.location.href = 'trips.php';
    });
</script>
<?php endif; ?>

</body>
</html>