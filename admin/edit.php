<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
require_once(__DIR__ . "/../db.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// جلب بيانات الرحلة
$res = $conn->query("SELECT * FROM trips WHERE id = $id");
$trip = $res->fetch_assoc();

if (!$trip) {
    die("الرحلة غير موجودة");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $price = (float)$_POST['price'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $description = $conn->real_escape_string($_POST['description']);
    
    // --- التصحيح هنا: التأكد من أن الأسماء تطابق الـ HTML name ---
    $req_ar = $conn->real_escape_string($_POST['required_files_ar']); 
    $req_fr = $conn->real_escape_string($_POST['required_files_fr']);
    $req_en = $conn->real_escape_string($_POST['required_files_en']);

    $sql = "UPDATE trips SET 
            title = '$title', 
            price = '$price', 
            start_date = '$start_date', 
            end_date = '$end_date',
            description = '$description',
            required_files_ar = '$req_ar',
            required_files_fr = '$req_fr',
            required_files_en = '$req_en' 
            WHERE id = $id";

    if ($conn->query($sql)) {
        $success = true;
        // تحديث مصفوفة trip لتعرض البيانات الجديدة فوراً في الصفحة
        $trip['description'] = $_POST['description'];
        $trip['required_files_ar'] = $_POST['required_files_ar'];
        $trip['required_files_fr'] = $_POST['required_files_fr'];
        $trip['required_files_en'] = $_POST['required_files_en'];
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل رحلة: <?= htmlspecialchars($trip['title']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-gray-100 p-4 md:p-8">

<div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden">
    <div class="bg-blue-600 p-6 text-white text-center">
        <h1 class="text-2xl font-bold">تعديل بيانات الرحلة والوثائق</h1>
    </div>

    <form method="POST" class="p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-gray-700 font-bold mb-2">عنوان الرحلة</label>
                <input type="text" name="title" value="<?= htmlspecialchars($trip['title']) ?>" class="w-full px-4 py-2 border rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2">السعر (دج)</label>
                <input type="number" name="price" value="<?= $trip['price'] ?>" class="w-full px-4 py-2 border rounded-xl">
            </div>
            <div class="flex gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-bold mb-1">تاريخ البداية</label>
                    <input type="date" name="start_date" value="<?= $trip['start_date'] ?>" class="w-full px-2 py-2 border rounded-xl">
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-bold mb-1">تاريخ النهاية</label>
                    <input type="date" name="end_date" value="<?= $trip['end_date'] ?>" class="w-full px-2 py-2 border rounded-xl">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-gray-700 font-bold mb-2">وصف الرحلة (عام)</label>
            <textarea name="description" rows="4" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"><?= htmlspecialchars($trip['description'] ?? '') ?></textarea>
        </div>

        <div class="space-y-4 bg-gray-50 p-4 rounded-2xl border border-gray-100">
            <h3 class="font-bold text-gray-700 border-r-4 border-green-500 pr-3">الوثائق المطلوبة بعدة لغات</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-blue-600 mb-1">بالعربية (AR)</label>
                    <textarea name="required_files_ar" rows="4" class="w-full px-3 py-2 border rounded-xl text-sm"><?= htmlspecialchars($trip['required_files_ar'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-red-600 mb-1">بالفرنسية (FR)</label>
                    <textarea name="required_files_fr" rows="4" dir="ltr" class="w-full px-3 py-2 border rounded-xl text-sm"><?= htmlspecialchars($trip['required_files_fr'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-green-600 mb-1">بالإنجليزية (EN)</label>
                    <textarea name="required_files_en" rows="4" dir="ltr" class="w-full px-3 py-2 border rounded-xl text-sm"><?= htmlspecialchars($trip['required_files_en'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="flex-1 bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 transition">حفظ التعديلات</button>
            <a href="trips.php" class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-xl font-bold text-center">إلغاء</a>
        </div>
    </form>
</div>

<?php if(isset($success)): ?>
<script>
    Swal.fire({ title: 'تم التحديث!', text: 'تم حفظ البيانات بنجاح', icon: 'success' })
    .then(() => { window.location.href = 'trips.php'; });
</script>
<?php endif; ?>

</body>
</html>