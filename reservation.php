<?php include "lang.php"; ?>
<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("خطأ: لم يتم تحديد الرحلة.");
}

// تأمين المعرف القادم من الرابط
$trip_id = mysqli_real_escape_string($conn, $_GET['id']);

// تحديد اللغة الحالية (افتراضياً العربية) لضمان عدم حدوث خطأ null
$current_lang = isset($lang) ? $lang : 'ar';
$allowed_langs = ['ar', 'fr', 'en'];
if (!in_array($current_lang, $allowed_langs)) {
    $current_lang = 'ar';
}

// تحديد أسماء الأعمدة بناءً على اللغة المحددة
$req_files_col = "required_files_" . $current_lang;
// إذا كان لديك أعمدة ترجمة لاسم الوجهة (destinations) يمكنك تطبيق نفس المنطق هنا
$dest_name_col = "name"; // غيّرها إلى "name_" . $current_lang إذا كان جدول الدول مترجماً أيضاً

// الاستعلام مع استخدام COALESCE كحماية إضافية لمنع ظهور null في الواجهة
$query = "SELECT trips.*, 
                 COALESCE(trips.$req_files_col, trips.required_files_ar) AS required_files,
                 destinations.$dest_name_col AS dest_name 
          FROM trips 
          LEFT JOIN destinations ON trips.destination_id = destinations.id 
          WHERE trips.id = '$trip_id'";

$result = mysqli_query($conn, $query);
$trip = mysqli_fetch_assoc($result);

if (!$trip) {
    die("الرحلة غير موجودة.");
}

$booking_success = false;

// معالجة الحجز
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // تجميع بيانات الوصف (desc)
    $arrival_date = $_POST['arrival_date'];
    $departure_date = $_POST['departure_date'];
    $total_people = $_POST['total_people'];
    $adults = $_POST['adults'] ?? 0;
    $children = $_POST['children'] ?? 0;

    $desc_content = "تاريخ  الدهاب : $arrival_date ; ";
    $desc_content .= "تاريخ المغادرة : $departure_date ; ";
    $desc_content .= "عدد الأشخاص: $total_people ; ";
    $desc_content .= "البالغين: $adults ; ";
    $desc_content .= "الأطفال: $children";

    $desc_final = mysqli_real_escape_string($conn, $desc_content);

    // معالجة الملفات
    $uploaded_paths = [];
    if (!empty($_FILES['user_files']['name'][0])) {
        foreach ($_FILES['user_files']['tmp_name'] as $key => $tmp_name) {
            $file_name = time() . "_" . $_FILES['user_files']['name'][$key];
            $target_file = "uploads/" . $file_name;
            if (move_uploaded_file($tmp_name, $target_file)) {
                $uploaded_paths[] = $target_file;
            }
        }
    }
    $files_string = implode(';', $uploaded_paths);

    // إدخال البيانات مع جعل service_id = NULL
    $sql = "INSERT INTO bookings (trip_id, service_id, full_name, phone, email, files, `desc`) 
            VALUES ('$trip_id', NULL, '$full_name', '$phone', '$email', '$files_string', '$desc_final')";

    if (mysqli_query($conn, $sql)) {
        $booking_success = true;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حجز رحلة | <?php echo htmlspecialchars($trip['title']); ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
    <style>
        :root {
            --primary: #2a9d8f;
            --dark: #264653;
            --accent: #e9c46a;
            --light-bg: #f8fafc;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--light-bg);
            margin: 0;
            padding: 0;
        }

        .wrapper {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            min-height: 100vh;
            padding-bottom: 40px;
        }

        .swiper {
            width: 100%;
            height: 320px;
        }

        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .info-card {
            padding: 25px;
            background: white;
            border-top-left-radius: 30px;
            border-top-right-radius: 30px;
            margin-top: -35px;
            position: relative;
            z-index: 10;
            box-shadow: 0 -10px 20px rgba(0, 0, 0, 0.05);
        }

        .trip-title {
            font-size: 1.6rem;
            color: var(--dark);
            margin: 0;
            font-weight: 700;
        }

        .price-tag {
            font-size: 1.5rem;
            color: var(--primary);
            font-weight: 800;
            margin: 10px 0;
            display: block;
        }

        .box-section {
            margin: 20px 0;
            padding: 15px;
            border-radius: 12px;
        }

        .desc-box {
            background: #f8fafc;
            border-right: 4px solid var(--dark);
        }

        .docs-needed-box {
            background: #f0fdf4;
            border: 1px solid #dcfce7;
            border-right: 4px solid #22c55e;
        }

        .payment-box {
            background: #fffbeb;
            border: 1px dashed var(--accent);
            padding: 15px;
            border-radius: 15px;
            margin: 20px 0;
            text-align: center;
        }

        .ccp-num {
            display: block;
            font-size: 1.4rem;
            font-weight: bold;
            color: #b91c1c;
            margin: 5px 0;
            font-family: monospace;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 0.9rem;
            color: var(--dark);
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            font-family: 'Cairo';
            box-sizing: border-box;
        }

        .form-row {
            display: flex;
            gap: 10px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .upload-zone {
            border: 2px dashed var(--primary);
            padding: 20px;
            border-radius: 12px;
            background: #f0fdfa;
            text-align: center;
            cursor: pointer;
            position: relative;
        }

        #file-input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        #preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 10px;
            margin-top: 15px;
        }

        .img-thumb {
            position: relative;
            width: 80px;
            height: 80px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #cbd5e0;
        }

        .img-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .del-btn {
            position: absolute;
            top: 0;
            left: 0;
            background: #ef4444;
            color: white;
            border: none;
            padding: 2px 8px;
            cursor: pointer;
            border-bottom-right-radius: 10px;
        }

        .submit-btn {
            width: 100%;
            background: var(--dark);
            color: white;
            padding: 18px;
            border: none;
            border-radius: 12px;
            font-weight: bold;
            font-size: 1.1rem;
            cursor: pointer;
            margin-top: 15px;
        }

        .back-nav {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.9);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #264653;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }
    </style>
</head>

<body>
    <br>
    <div class="wrapper">
        <a href="trips.php" class="back-nav"><i class="fas fa-arrow-right"></i></a>

        <div class="swiper mySwiper">
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-wrapper">
                <?php
                $images = explode(';', $trip['image']);
                foreach ($images as $img): if (!empty(trim($img))): ?>
                        <div class="swiper-slide"><img src="<?php echo htmlspecialchars(trim($img)); ?>"></div>
                <?php endif;
                endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>

        <div class="info-card">
            <h1 class="trip-title"><?php echo htmlspecialchars($trip['title']); ?></h1>
            <span class="price-tag"><?php echo number_format($trip['price'], 2); ?> <?php echo ($lang == 'ar') ? 'د.ج' : 'DZD'; ?></span>

            <div class="box-section desc-box">
                <h4><i class="fas fa-plane-departure"></i> <?php echo ($lang == 'fr') ? 'À propos du voyage :' : (($lang == 'en') ? 'About the trip:' : 'حول الرحلة:'); ?></h4>
                <p><?php echo nl2br(htmlspecialchars($trip['description'])); ?></p>
            </div>

            <div class="box-section docs-needed-box">
                <h4><i class="fas fa-file-signature"></i> <?php echo ($lang == 'fr') ? 'Documents requis pour la réservation :' : (($lang == 'en') ? 'Documents required for booking:' : 'الوثائق المطلوبة للحجز:'); ?></h4>
                <div style="font-size: 0.95rem; color: #166534; font-weight: 600;">
                    <?php
                    if (!empty($trip['required_files'])) {
                        echo nl2br(htmlspecialchars($trip['required_files']));
                    } else {
                        echo ($lang == 'fr') ? 'Aucun document spécifié, veuillez joindre uniquement le reçu de paiement.' : (($lang == 'en') ? 'No specific documents, please attach the payment receipt only.' :
                            'لا توجد وثائق محددة، يرجى إرفاق وصل الدفع فقط.');
                    }
                    ?>
                </div>
            </div>

            <form id="res-form" method="POST" enctype="multipart/form-data">
                <h3 style="border-bottom: 2px solid var(--primary); padding-bottom: 5px;">
                    <?php echo ($lang == 'fr') ? 'Informations Personnelles' : (($lang == 'en') ? 'Personal Information' : 'المعلومات الشخصية'); ?>
                </h3>

                <div class="form-group">
                    <input type="text" name="full_name"
                        placeholder="<?php echo ($lang == 'fr') ? 'Nom et prénom (en français)' : (($lang == 'en') ? 'Full Name (in English/French)' : 'الاسم واللقب بالفرنسية كما في بطاقة التعريف'); ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="<?php echo ($lang == 'fr') ? 'Numéro de téléphone' : (($lang == 'en') ? 'Phone Number' : 'رقم الهاتف'); ?>" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="<?php echo ($lang == 'fr') ? 'E-mail' : (($lang == 'en') ? 'Email Address' : 'البريد الإلكتروني'); ?>" required>
                    </div>
                </div>

                <h3 style="border-bottom: 2px solid var(--primary); padding-bottom: 5px; margin-top: 20px;">
                    <?php echo ($lang == 'fr') ? 'Détails du voyage' : (($lang == 'en') ? 'Trip Details' : 'تفاصيل الرحلة'); ?>
                </h3>

                <div class="form-row">
                    <div class="form-group">
                        <label><?php echo ($lang == 'fr') ? 'Date de départ' : (($lang == 'en') ? 'Departure Date' : 'تاريخ الانطلاق'); ?></label>
                        <input type="date" name="arrival_date" required>
                    </div>
                    <div class="form-group">
                        <label><?php echo ($lang == 'fr') ? 'Date de retour' : (($lang == 'en') ? 'Return Date' : 'تاريخ العودة'); ?></label>
                        <input type="date" name="departure_date" required>
                    </div>
                </div>

                <div class="form-group">
                    <label><?php echo ($lang == 'fr') ? 'Nombre total de personnes' : (($lang == 'en') ? 'Total number of people' : 'إجمالي عدد الأشخاص المسافرين'); ?></label>
                    <input type="number" name="total_people" min="1" placeholder="<?php echo ($lang == 'ar') ? 'مثلاً: 3' : 'Ex: 3'; ?>" required>
                </div>

                <div style="background: #f1f5f9; padding: 15px; border-radius: 10px; margin-bottom: 15px;">
                    <p style="margin:0 0 10px 0; font-weight: bold; font-size: 0.9rem;">
                        <?php echo ($lang == 'fr') ? 'Si famille (Optionnel) :' : (($lang == 'en') ? 'If family (Optional):' : 'إذا كانت عائلة (اختياري):'); ?>
                    </p>
                    <div class="form-row">
                        <div class="form-group">
                            <label><?php echo ($lang == 'fr') ? 'Nombre d\'adultes' : (($lang == 'en') ? 'Number of adults' : 'عدد البالغين'); ?></label>
                            <input type="number" name="adults" min="0" value="0">
                        </div>
                        <div class="form-group">
                            <label><?php echo ($lang == 'fr') ? 'Nombre d\'enfants' : (($lang == 'en') ? 'Number of children' : 'عدد الأطفال'); ?></label>
                            <input type="number" name="children" min="0" value="0">
                        </div>
                    </div>
                </div>

                <div class="upload-zone">
                    <i class="fas fa-folder-open" style="font-size: 1.8rem; color: var(--primary);"></i>
                    <p style="margin:5px 0 0 0; font-weight:bold;">
                        <?php echo ($lang == 'fr') ? 'Cliquez pour télécharger les documents + reçu' : (($lang == 'en') ? 'Click to upload documents + receipt' :
                            'اضغط لرفع الوثائق + الوصل'); ?>
                    </p>
                    <input type="file" id="file-input" multiple>
                </div>

                <div id="preview-grid"></div>

                <button type="submit" class="submit-btn">
                    <?php echo ($lang == 'fr') ? 'Envoyer la demande maintenant' : (($lang == 'en') ? 'Submit booking request now' :
                        'إرسال طلب الحجز الآن'); ?>
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    // 1. إعداد السلايدر (Swiper)
    var swiper = new Swiper(".mySwiper", {
        pagination: { el: ".swiper-pagination", clickable: true },
        loop: true,
        navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
    });

    // 2. إدارة رفع الملفات
    let filesArray = [];
    const fInput = document.getElementById('file-input');

    if(fInput) {
        fInput.addEventListener('change', (e) => {
            for (let i = 0; i < e.target.files.length; i++) {
                filesArray.push(e.target.files[i]);
            }
            render();
            sync();
        });
    }

    function render() {
        const grid = document.getElementById('preview-grid');
        grid.innerHTML = '';
        filesArray.forEach((f, i) => {
            const d = document.createElement('div');
            d.className = 'img-thumb';
            if (f.type.startsWith('image/')) {
                const r = new FileReader();
                r.onload = (ev) => {
                    d.innerHTML = `<img src="${ev.target.result}"><button type="button" class="del-btn" onclick="remove(${i})">×</button>`;
                };
                r.readAsDataURL(f);
            } else {
                d.innerHTML = `<div style="padding:15px; font-size:10px; word-break:break-all;">${f.name.substring(0,8)}</div><button type="button" class="del-btn" onclick="remove(${i})">×</button>`;
            }
            grid.appendChild(d);
        });
    }

    function remove(i) {
        filesArray.splice(i, 1);
        render();
        sync();
    }

    function sync() {
        const dt = new DataTransfer();
        filesArray.forEach(f => dt.items.add(f));
        fInput.files = dt.files;
        fInput.name = "user_files[]";
    }

    // 3. عرض نافذة النجاح (SweetAlert)
    <?php if ($booking_success): ?>
        <?php
        if ($lang == 'fr') {
            $title = "Demande envoyée !";
            $text = "Nous vérifierons la validité des documents et du reçu joint و nous vous répondrons bientôt.";
            $confirm = "D'accord";
        } elseif ($lang == 'en') {
            $title = "Request Sent!";
            $text = "We will verify the validity of the documents and the attached receipt and get back to you soon.";
            $confirm = "OK";
        } else {
            $title = "تم إرسال طلبك!";
            $text = "سنتأكد من صحة الوثائق والوصل المرفق ونقوم بالرد عليك قريباً.";
            $confirm = "حسناً";
        }
        ?>

        Swal.fire({
            icon: 'success',
            title: '<?php echo $title; ?>',
            text: '<?php echo $text; ?>',
            confirmButtonText: '<?php echo $confirm; ?>',
            confirmButtonColor: '#264653'
        }).then(() => {
            window.location.href = 'index.php?lang=<?php echo $lang; ?>';
        });
    <?php endif; ?>
</script>


</body>

</html>