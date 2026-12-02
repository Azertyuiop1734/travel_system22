<?php
// إعداد الصفحة الحالية للـ Sidebar
$current_page = 'messages.php';
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
require_once(__DIR__ . "/../db.php");

// معالجة الحذف عبر طلب POST (AJAX)
if (isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    $del_query = "DELETE FROM messages WHERE id = $id";
    if (mysqli_query($conn, $del_query)) {
        echo "success";
        exit;
    }
}

// جلب عدد الرسائل للتنبيه في السايد بار
$res_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM messages");
$message_count = mysqli_fetch_assoc($res_count)['total'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رسائل العملاء - سفرياتنا</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;900&display=swap');
        body { font-family: 'Tajawal', sans-serif; }
        
        .sidebar-active { 
            background: #f8fafc; 
            color: #1e3a8a; 
            border: 1px solid #e2e8f0;
            position: relative;
        }

        .sidebar-active::before {
            content: "";
            position: absolute;
            right: 0;
            top: 20%;
            height: 60%;
            width: 4px;
            background: #2563eb;
            border-radius: 4px 0 0 4px;
        }

        #sidebar { transition: transform 0.3s ease-in-out; }
        .message-cell { min-width: 200px; max-width: 400px; white-space: normal; word-wrap: break-word; }
    </style>
</head>
<body class="bg-gray-50 overflow-x-hidden">

    <header class="lg:hidden bg-white border-b p-3 flex justify-between items-center sticky top-0 z-50 shadow-sm">
        <button id="menuBtn" class="text-blue-600 text-3xl px-2">
            <i class="fas fa-bars"></i>
        </button>
        <div class="flex items-center gap-2">
            <span class="text-blue-700 font-black text-xl">لوحة التحكم</span>
            <img src="images/logo1.jpg" class="h-10 w-10 rounded-lg object-cover" alt="Logo">
        </div>
    </header>

    <div class="flex min-h-screen relative">
        <aside id="sidebar" class="fixed inset-y-0 right-0 z-[60] w-72 bg-white border-l border-gray-200 translate-x-full lg:translate-x-0 lg:static shadow-2xl lg:shadow-none overflow-y-auto">
            <div class="flex flex-col h-full">
                <div class="p-6 flex flex-col items-center border-b border-gray-50">
                    <img src="images/logo1.jpg" class="h-14 w-14 mb-2 object-contain" alt="Logo">
                    <h1 class="text-xl font-black text-blue-800">Sweet Travel</h1>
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

    <?php if($message_count > 0): ?>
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
                <i class="fas fa-concierge-bell ml-3 w-5 text-center"></i><span>إضافة  خدمة</span>
            </a>
            <a href="destination.php" class="flex items-center px-4 py-3 text-gray-700 rounded-xl transition-all <?= ($current_page == 'destination.php') ? 'sidebar-active' : 'hover:bg-gray-100' ?>">
                <i class="fas fa-map-marked-alt ml-3 w-5 text-center"></i><span>إضافة وجهة جديدة</span>
            </a>
        </nav>

            </div>
        </aside>

        <div id="overlay" class="fixed inset-0 bg-black/40 z-[55] hidden lg:hidden backdrop-blur-sm"></div>

        <main class="flex-1 p-4 md:p-8 w-full overflow-x-auto">
            <div class="max-w-7xl mx-auto">
                <div class="mb-8 flex justify-between items-center">
                    <h2 class="text-2xl font-black text-slate-800">بريد الوارد</h2>
                </div>

                <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto font-sans">
                        <table class="w-full text-right border-collapse">
                            <thead class="bg-gray-50 border-b">
                                <tr>
                                    <th class="px-6 py-4 font-bold text-gray-600 text-sm">المرسل</th>
                                    <th class="px-6 py-4 font-bold text-gray-600 text-sm">الموضوع</th>
                                    <th class="px-6 py-4 font-bold text-gray-600 text-sm">الرسالة</th>
                                    <th class="px-6 py-4 font-bold text-gray-600 text-sm">الإجراء</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php
                                $result = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");
                                while($row = mysqli_fetch_assoc($result)):
                                ?>
                                <tr id="row-<?= $row['id'] ?>" class="hover:bg-blue-50/50 transition-all">
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-800"><?= htmlspecialchars($row['nom']) ?></div>
                                        <div class="text-[10px] text-gray-400"><?= htmlspecialchars($row['email']) ?></div>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-bold text-blue-700">
                                        <?= htmlspecialchars($row['sujet']) ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600 message-cell">
                                        <?= nl2br(htmlspecialchars($row['message'])) ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <button onclick="deleteMsg(<?= $row['id'] ?>)" class="text-red-500 bg-red-50 p-3 rounded-xl hover:bg-red-600 hover:text-white transition-all shadow-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // تحكم السايد بار
        const menuBtn = document.getElementById('menuBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        function toggleSidebar() {
            sidebar.classList.toggle('translate-x-full');
            overlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        }

        menuBtn.onclick = toggleSidebar;
        overlay.onclick = toggleSidebar;

        // وظيفة الحذف بـ SweetAlert2
        function deleteMsg(id) {
            Swal.fire({
                title: 'هل أنت متأكد؟',
                text: "سيتم حذف هذه الرسالة نهائياً!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'نعم، احذفها',
                cancelButtonText: 'إلغاء',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('delete_id', id);

                    fetch('messages.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.text())
                    .then(data => {
                        if(data.trim() === "success") {
                            Swal.fire({
                                title: 'تم الحذف!',
                                icon: 'success',
                                timer: 1000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('خطأ!', 'حدث خطأ غير متوقع.', 'error');
                        }
                    });
                }
            })
        }
    </script>
</body>
</html>