<?php
// تحديد الصفحة الحالية لتلوين القسم
$currentPage = basename($_SERVER['PHP_SELF']);
$menuItems = [
    ['url' => 'home_page.php', 'label' => 'Homepage', 'color' => 'text-blue-600'],
    ['url' => 'trips.php', 'label' => 'الرحلات', 'color' => 'text-blue-600'],
    ['url' => 'admin.php', 'label' => 'إضافة خدمة', 'color' => 'text-blue-600'],
    ['url' => 'bookings.php', 'label' => 'الحجوزات', 'color' => 'text-blue-600'],
    ['url' => 'logout.php', 'label' => 'تسجيل الخروج', 'color' => 'text-red-600']
];
?>

<!-- Sidebar Desktop -->
<div class="bg-white w-64 min-h-screen p-5 shadow-lg hidden md:block">
    <div class="text-2xl font-bold mb-8 text-blue-600">لوحة التحكم</div>
    <nav class="flex flex-col gap-3">
        <?php foreach($menuItems as $item): 
            $active = ($currentPage == $item['url']) ? 'bg-blue-100 font-bold ' . $item['color'] : 'text-gray-700 hover:bg-gray-100';
        ?>
            <a href="<?= $item['url'] ?>" class="px-4 py-2 rounded-lg transition-colors <?= $active ?>">
                <?= $item['label'] ?>
            </a>
        <?php endforeach; ?>
    </nav>
</div>

<!-- Mobile Sidebar Toggle Button -->
<div class="md:hidden fixed top-4 right-4 z-50">
    <button id="menu-btn" class="p-2 bg-blue-600 text-white rounded-lg">☰</button>
</div>

<!-- Mobile Sidebar -->
<div id="mobile-menu" class="fixed inset-0 bg-white z-40 transform translate-x-full transition-transform md:hidden p-5 overflow-y-auto">
    <button id="close-menu" class="mb-5 p-2 bg-red-500 text-white rounded-lg w-full">إغلاق</button>
    <nav class="flex flex-col gap-3">
        <?php foreach($menuItems as $item): 
            $active = ($currentPage == $item['url']) ? 'bg-blue-100 font-bold ' . $item['color'] : 'text-gray-700 hover:bg-gray-100';
        ?>
            <a href="<?= $item['url'] ?>" class="px-4 py-2 rounded-lg transition-colors <?= $active ?>">
                <?= $item['label'] ?>
            </a>
        <?php endforeach; ?>
    </nav>
</div>

<script>
const menuBtn = document.getElementById('menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
const closeMenu = document.getElementById('close-menu');

// فتح Sidebar للموبايل
menuBtn.addEventListener('click', () => {
    mobileMenu.classList.remove('translate-x-full');
    mobileMenu.classList.add('translate-x-0');
});

// إغلاق Sidebar للموبايل
closeMenu.addEventListener('click', () => {
    mobileMenu.classList.remove('translate-x-0');
    mobileMenu.classList.add('translate-x-full');
});
</script>
