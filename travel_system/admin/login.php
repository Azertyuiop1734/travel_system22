<?php
session_start();

// إذا كان المستخدم مسجلاً للدخول بالفعل، يتم توجيهه للرئيسية
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: home_page.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'];

    // التحقق من كلمة المرور المطلوبة
    if ($password === "LOT39") {
        // إنشاء الجلسة
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['login_time'] = time();
        
        // التوجيه إلى الصفحة الرئيسية
        header("Location: home_page.php");
        exit;
    } else {
        $error = "كلمة المرور غير صحيحة!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - لوحة التحكم</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
     <link rel="icon" type="image/x-icon" href="/images/logo2.jpg">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-gray-100">
        <div class="text-center mb-8">
            <img src="../images/logo1.jpg" alt="Logo" class="h-20 w-20 mx-auto mb-4 rounded-xl shadow-md object-cover">
            <h2 class="text-2xl font-bold text-gray-800">تسجيل دخول المسؤول</h2>
            <p class="text-gray-500 mt-2">يرجى إدخال كلمة المرور للمتابعة</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded-lg mb-6 text-center text-sm font-bold border border-red-100">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">كلمة المرور</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all text-center tracking-widest"
                    placeholder="••••••••">
            </div>

            <button type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-colors shadow-lg shadow-blue-200">
                دخول
            </button>
        </form>
    </div>

</body>
</html>