<?php
session_start();

// تغيير اللغة عند الضغط على الزر
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

// اللغة الافتراضية
$lang = $_SESSION['lang'] ?? 'ar';

// تحميل ملف اللغة
$translations = include __DIR__ . "/lang/$lang.php";
?>
