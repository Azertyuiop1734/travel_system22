<?php
require_once(__DIR__ . "/db.php");

// 1. استقبال الأيدي والتأكد من صحته
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$service_id = (int)$_GET['id'];

// 2. جلب معلومات الخدمة واسم الدولة المرتبطة بها
$sql_service = "SELECT s.*, d.name AS destination_name 
                FROM services s 
                LEFT JOIN destinations d ON s.destination_id = d.id 
                WHERE s.id = $service_id";
$service_res = mysqli_query($conn, $sql_service);
$service_data = mysqli_fetch_assoc($service_res);

if (!$service_data) {
    die("الخدمة غير موجودة.");
}

// 3. جلب الوثائق المطلوبة لهذه الخدمة
$sql_docs = "SELECT * FROM required_documents WHERE service_id = $service_id";
$docs_res = mysqli_query($conn, $sql_docs);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
     <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الخدمة - <?= htmlspecialchars($service_data['name']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body class="bg-gray-50">

    <header class="bg-white border-b sticky top-0 z-50 px-4 py-4 mb-6">
        <div class="max-w-3xl mx-auto flex items-center justify-between">
            <a href="f2.php" class="text-blue-600 font-bold flex items-center hover:text-blue-800 transition-colors">
                <span class="ml-2">→</span> العودة
            </a>
            <h1 class="text-lg font-bold text-gray-800">تفاصيل المتطلبات</h1>
            <div class="w-10"></div>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 pb-12">
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
            <p class="text-blue-600 text-sm font-bold mb-1"><?= htmlspecialchars($service_data['destination_name']) ?></p>
            <h2 class="text-2xl font-extrabold text-gray-800"><?= htmlspecialchars($service_data['name']) ?></h2>
        </div>

        <h3 class="text-gray-500 text-sm font-bold mb-4 uppercase tracking-widest">الوثائق والمستندات المطلوبة:</h3>
        
        <div class="space-y-4">
            <?php if (mysqli_num_rows($docs_res) > 0): ?>
                <?php while($doc = mysqli_fetch_assoc($docs_res)): ?>
                    
                    <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                        <h4 class="font-bold text-gray-800 mb-1"><?= htmlspecialchars($doc['document_name']) ?></h4>
                        <?php if(!empty($doc['description'])): ?>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                <?= nl2br(htmlspecialchars($doc['description'])) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-10 bg-gray-100 rounded-xl">
                    <p class="text-gray-500">لا توجد وثائق محددة لهذه الخدمة حالياً.</p>
                </div>
            <?php endif; ?>
        </div>

    </main>

</body>
</html>