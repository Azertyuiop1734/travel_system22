<?php
// 1. الاتصال بقاعدة البيانات
include "db1.php";
$service_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// فحص وجود الخدمة
$check = $pdo->prepare("SELECT id FROM services WHERE id = ?");
$check->execute([$service_id]);
if (!$check->fetch()) {
    die("الخدمة غير موجودة.");
}

// 3. معالجة الإرسال (تعديل بسيط ليتناسب مع SweetAlert)
$success = false;
if (isset($_POST['submit_booking'])) {
     $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    
    // تجميع الوصف (desc)
$details = [
    "الميلاد: " . ($_POST['birth_date'] ?? ''),
    "الجنسية: " . ($_POST['nationality'] ?? ''),
    "الجنس: " . ($_POST['gender'] ?? ''),
    "المهنة: " . ($_POST['job'] ?? 'غير محدد'),

 
    "نوع الدعوة: " . ($_POST['invitation_type'] ?? ''),
    "نوع الدخول: " . ($_POST['entry_type'] ?? ''),

    "تاريخ الوصول: " . ($_POST['arrival_date'] ?? ''),
    "تاريخ المغادرة: " . ($_POST['departure_date'] ?? ''),

    "المدينة: " . ($_POST['city'] ?? ''),
    "نوع الإقامة: " . ($_POST['stay_type'] ?? ''),
    "عنوان الاقامة : " . (!empty($_POST['hotel_name']) ? $_POST['hotel_name'] : 'غير محدد'),

    "عدد الاشخاص: " . ($_POST['adults'] ?? '0'),
    


    "ملاحظات: " . (!empty($_POST['notes']) ? $_POST['notes'] : 'لا توجد')
];

    $desc_string = implode(" ; ", $details);

    $notes = $_POST['notes'] ?? '';
    $uploaded_paths = [];

    if (!empty($_FILES['documents']['name'][0])) {
        if (!is_dir('uploads')) mkdir('uploads', 0777, true);
        foreach ($_FILES['documents']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['documents']['error'][$key] == 0) {
                $file_name = time() . "_" . $_FILES['documents']['name'][$key];
                $target = "uploads/" . $file_name;
                if (move_uploaded_file($tmp_name, $target)) {
                    $uploaded_paths[] = $target;
                }
            }
        }
    }
    $files_db = implode(" ; ", $uploaded_paths);

    try {
       $sql = "INSERT INTO bookings (service_id, full_name, phone, email, files, booking_date, state, `desc`) 
            VALUES (?, ?, ?, ?, ?, NOW(), 'InProcess', ?)";
    $stmt = $pdo->prepare($sql);
        $stmt->execute([$service_id, $full_name, $phone, $email, $files_db, $desc_string]);
        $success = true; // متغير لتشغيل التنبيه
    } catch (PDOException $e) {
        $error_msg = $e->getMessage();
    }
}
$stmtDocs = $pdo->prepare("SELECT document_name FROM required_documents WHERE service_id = ?");
$stmtDocs->execute([$service_id]);
$required_docs = $stmtDocs->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
       <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأكيد الحجز ورفع الملفات</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; scroll-behavior: smooth; }
        .input-focus { transition: all 0.3s ease; border: 2px solid #f1f5f9; }
        .input-focus:focus { border-color: #2563eb; background-color: white; ring: 0; outline: none; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.1); }
        .file-preview { position: relative; width: 85px; height: 85px; animation: scaleIn 0.3s ease; }
        @keyframes scaleIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .file-preview img { width: 100%; height: 100%; object-fit: cover; border-radius: 12px; border: 2px solid #e2e8f0; }
        .remove-btn { position: absolute; top: -8px; left: -8px; background: #ef4444; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 2px solid white; font-size: 10px; z-index: 20; }
        .section-card { background: white; border-radius: 24px; padding: 24px; border: 1px solid #f1f5f9; margin-bottom: 24px; }
    </style>
</head>
<body class="bg-[#f8fafc] pb-10">
<!-- Tailwind CDN -->


<!-- زر العودة -->
<div class="w-full bg-white shadow-md p-3 fixed top-0 left-0 z-50">
    <button 
        onclick="goBackPage()"
        class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm md:text-base transition duration-300 active:scale-95"
    >
        <!-- أيقونة سهم -->
        <svg xmlns="http://www.w3.org/2000/svg" 
             class="w-5 h-5" 
             fill="none" 
             viewBox="0 0 24 24" 
             stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M15 19l-7-7 7-7" />
        </svg>
        عودة
    </button>
</div>

<!-- مسافة حتى لا يغطي الزر المحتوى -->
<div class="mt-16"></div>

<script>
function goBackPage() {
    window.location.href = "consular_invitation.php";
}
</script>

<div class="max-w-3xl mx-auto px-4 pt-8">
    
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-slate-800">تأكيد طلبك</h1>
        <p class="text-slate-500 mt-2">يرجى استكمال البيانات وإرفاق الوثائق المطلوبة</p>
    </div>

    <div class="bg-blue-600 rounded-3xl p-6 shadow-lg shadow-blue-200 mb-8 text-white relative overflow-hidden">
        <div class="relative z-10">
            <h4 class="font-bold mb-3 flex items-center gap-2 text-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                الوثائق المطلوبة منك:
            </h4>
            <div class="flex flex-wrap gap-2">
                <?php if(isset($required_docs)): foreach($required_docs as $doc): ?>
                    <span class="bg-white/20 backdrop-blur-md text-white px-4 py-1.5 rounded-full text-sm font-medium border border-white/30">
                        # <?= $doc['document_name'] ?>
                    </span>
                <?php endforeach; endif; ?>
            </div>
        </div>
        <div class="absolute -bottom-4 -left-4 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
    </div>

    <form id="bookingForm" method="POST" enctype="multipart/form-data">

        <div class="section-card shadow-sm">
            <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                <span class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-sm">01</span>
                البيانات الشخصية
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">   الاسم واللقب ب الفرنسية كما في بطاقة التعريف </label>
                    <input type="text" name="full_name" required placeholder="John Doe" class="w-full p-3.5 bg-slate-50 rounded-2xl input-focus">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">البريد الإلكتروني</label>
                    <input type="email" name="email" required placeholder="example@mail.com" class="w-full p-3.5 bg-slate-50 rounded-2xl input-focus">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">رقم الهاتف</label>
                    <input type="tel" name="phone" required placeholder="+213...." class="w-full p-3.5 bg-slate-50 rounded-2xl input-focus text-left" dir="ltr">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">تاريخ الميلاد</label>
                    <input type="date" name="birth_date" required class="w-full p-3.5 bg-slate-50 rounded-2xl input-focus">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">الجنسية</label>
                    <input type="text" name="nationality" required placeholder="مثال: سعودي" class="w-full p-3.5 bg-slate-50 rounded-2xl input-focus">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">الجنس</label>
                    <select name="gender" required class="w-full p-3.5 bg-slate-50 rounded-2xl input-focus">
                        <option value="">اختر الجنس</option>
                        <option value="ذكر">ذكر</option>
                        <option value="أنثى">أنثى</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">المهنة</label>
                    <input type="text" name="job" placeholder="مهندس، تاجر..." class="w-full p-3.5 bg-slate-50 rounded-2xl input-focus">
                </div>
            </div>
        </div>

        <div class="section-card shadow-sm">
            <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                <span class="w-8 h-8 bg-green-100 text-green-600 rounded-lg flex items-center justify-center text-sm">02</span>
                معلومات السفر والإقامة
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">نوع الدعوة</label>
                    <select name="invitation_type" class="w-full p-3.5 bg-slate-50 rounded-2xl input-focus">
                      <option value="دعوة سياحية">دعوة سياحية</option>
    <option value="دعوة عائلية أو شخصية">دعوة عائلية أو شخصية</option>
    <option value="دعوة عمل أو تجارية">دعوة عمل أو تجارية</option>
    <option value="دعوة لحضور مؤتمر أو معرض">دعوة لحضور مؤتمر أو معرض</option>
    <option value="دعوة دراسية أو تدريبية">دعوة دراسية أو تدريبية</option>
    <option value="دعوة طبية للعلاج">دعوة طبية للعلاج</option>
    <option value="دعوة ثقافية أو رياضية أو فنية">دعوة ثقافية أو رياضية أو فنية</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">نوع الدخول</label>
                    <select name="entry_type" class="w-full p-3.5 bg-slate-50 rounded-2xl input-focus">
                        <option value="مرة واحدة">مرة واحدة</option>
                        <option value="متعدد">متعدد</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">تاريخ الوصول المتوقع</label>
                    <input type="date" name="arrival_date" required class="w-full p-3.5 bg-slate-50 rounded-2xl input-focus">
                </div>
                  <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">تاريخ المغادرة المتوقع</label>
                    <input type="date" name="departure_date" required class="w-full p-3.5 bg-slate-50 rounded-2xl input-focus">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2"> (اختياري) المدينة المراد زيارتها </label>
                    <input type="text" name="city" placeholder="مثال: موسكو" class="w-full p-3.5 bg-slate-50 rounded-2xl input-focus">
                </div>

                <div class="md:col-span-2 grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 mb-1">عدد الاشخاص</label>
                        <input type="number" name="adults" value="1" min="1" class="w-full p-3 bg-slate-50 rounded-xl input-focus text-center">
                    </div>
                 
             
                </div>
            </div>
        </div>

        <div class="section-card border-2 border-dashed border-blue-200 bg-blue-50/30 shadow-none">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-blue-900">إرفاق المستندات</h3>
                <label class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-2xl text-sm font-bold cursor-pointer transition-all shadow-lg shadow-blue-200 active:scale-95">
                    + إضافة ملف
                    <input type="file" id="fileInput" multiple class="hidden" accept="image/*,.pdf">
                </label>
            </div>

            <input type="file" name="documents[]" id="finalFiles" multiple class="hidden">

            <div id="previewContainer" class="flex flex-wrap gap-4 min-h-[100px] items-center justify-center bg-white/50 rounded-2xl p-4">
                <div id="noFilesText" class="text-center">
                    <div class="w-12 h-12 bg-blue-100 text-blue-500 rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    </div>
                    <p class="text-slate-400 text-xs italic">اسحب الملفات هنا أو اضغط على "إضافة ملف"</p>
                </div>
            </div>
        </div>

        <div class="mb-8">
            <label class="block text-sm font-medium text-slate-700 mb-2">ملاحظات إضافية</label>
            <textarea name="notes" rows="3" placeholder="أي معلومات تود إضافتها..." class="w-full p-4 bg-white border border-slate-200 rounded-2xl input-focus"></textarea>
        </div>

        <button type="submit" name="submit_booking" class="w-full bg-slate-900 hover:bg-black text-white font-bold py-5 rounded-3xl shadow-2xl transition-all transform active:scale-[0.98] text-lg flex items-center justify-center gap-3">
            إرسال الطلب الآن
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
        </button>

    </form>
</div>
<script>
    const fileInput = document.getElementById('fileInput');
    const finalFiles = document.getElementById('finalFiles');
    const previewContainer = document.getElementById('previewContainer');
    const noFilesText = document.getElementById('noFilesText');

    let filesArray = [];

    fileInput.addEventListener('change', function() {
        const newFiles = Array.from(this.files);
        newFiles.forEach(file => filesArray.push(file));
        updateUI();
        this.value = ''; 
    });

    function updateUI() {
        // تحديث المعاينة
        const previews = previewContainer.querySelectorAll('.file-preview');
        previews.forEach(p => p.remove());

        if (filesArray.length > 0) {
            noFilesText.style.display = 'none';
            filesArray.forEach((file, index) => {
                const div = document.createElement('div');
                div.className = 'file-preview';
                
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        div.innerHTML = `<div class="remove-btn" onclick="removeFile(${index})">✕</div><img src="${e.target.result}">`;
                    };
                    reader.readAsDataURL(file);
                } else {
                    div.innerHTML = `<div class="remove-btn" onclick="removeFile(${index})">✕</div><div class="w-full h-full bg-gray-200 flex items-center justify-center text-[10px] text-gray-500 rounded-xl border">PDF</div>`;
                }
                previewContainer.appendChild(div);
            });
        } else {
            noFilesText.style.display = 'block';
        }

        // تحديث الحقل المخفي للإرسال
        const dataTransfer = new DataTransfer();
        filesArray.forEach(file => dataTransfer.items.add(file));
        finalFiles.files = dataTransfer.files;
    }

    window.removeFile = function(index) {
        filesArray.splice(index, 1);
        updateUI();
    }

    // عرض SweetAlert عند النجاح (يتم تفعيلها من PHP)
    <?php if($success): ?>
        Swal.fire({
            title: 'تم الإرسال بنجاح!',
            text: 'تم استلام طلبك ورفع مستنداتك بنجاح.',
            icon: 'success',
            confirmButtonText: 'حسناً',
            confirmButtonColor: '#2563eb',
            customClass: {
                popup: 'rounded-3xl',
                confirmButton: 'rounded-xl px-10 py-3'
            }
        }).then(() => {
            window.location.href = 'index.php';
        });
    <?php endif; ?>

    // عرض SweetAlert عند حدوث خطأ
    <?php if(isset($error_msg)): ?>
        Swal.fire({
            title: 'عذراً!',
            text: 'حدث خطأ: <?= $error_msg ?>',
            icon: 'error',
            confirmButtonText: 'محاولة أخرى',
            confirmButtonColor: '#ef4444'
        });
    <?php endif; ?>
</script>

</body>
</html>