<?php
$status = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_message'])) {
include 'db.php';
  
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    
    $nom = $conn->real_escape_string($_POST['nom']);
    $email = $conn->real_escape_string($_POST['email']);
    $sujet = $conn->real_escape_string($_POST['sujet']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO messages (nom, email, sujet, message) VALUES ('$nom', '$email', '$sujet', '$message')";

    if ($conn->query($sql) === TRUE) {
        $status = "success";
    } else {
        $status = "error";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <title>Diversion Voyage - Home</title>
    <style>
        .nav-scrolled { background: rgba(0, 0, 0, 0.85) !important; height: 70px !important; backdrop-filter: blur(10px); }
        .nav-link-effect { position: relative; }
        .nav-link-effect::after { content: ''; position: absolute; width: 0; height: 2px; bottom: 0; left: 0; background-color: #3b82f6; transition: width 0.3s ease; }
        .nav-link-effect:hover::after { width: 100%; }
        nav img { height: 55px; padding: 6px 10px; background: white; border-radius: 20px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); transition: all 0.3s ease; }
        nav img:hover { transform: scale(1.08); box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15); }
    </style>
</head>
<body class="bg-gray-100 overflow-x-hidden">

<nav id="main-nav" class="backdrop-blur-md fixed w-full z-[60] top-0 text-white bg-black/20 border-b border-white/10 transition-all duration-300 h-20 flex items-center">
    <div class="max-w-7xl mx-auto px-4 w-full flex items-center justify-between">
        <div class="flex items-center">
            <img src="Sweet.jpg" alt="Logo" class="h-12 w-auto object-contain">
        </div>

        <div class="hidden lg:flex items-center h-full text-xs font-bold uppercase tracking-widest">
            <a href="#" class="nav-link-effect px-4 h-full flex items-center transition text-blue-400">home</a>
            <a href="#" class="nav-link-effect px-4 h-full flex items-center transition hover:text-blue-400">consular invitation</a>
            <a href="#" class="nav-link-effect px-4 h-full flex items-center transition hover:text-blue-400">visa order</a>
            <a href="#" class="nav-link-effect px-4 h-full flex items-center transition hover:text-blue-400">Create a trip</a>
            <a href="#" class="nav-link-effect px-4 h-full flex items-center transition hover:text-blue-400">voyage organisé</a>
            <a href="#" class="ml-4 bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded-full transition duration-300 shadow-lg">Contact us</a>
        </div>

        <div class="lg:hidden flex items-center">
            <button id="mobile-menu-button" class="text-2xl focus:outline-none hover:text-blue-400 transition">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="fixed top-0 right-0 h-full w-72 bg-slate-900 transform translate-x-full transition-transform duration-300 ease-in-out z-[70] shadow-2xl">
        <div class="p-6 flex flex-col h-full text-white">
            <button id="close-menu" class="self-end text-3xl hover:text-red-400 transition">×</button>
            <div class="mt-8 flex flex-col space-y-1">
                <a href="#" class="py-4 px-4 rounded-lg hover:bg-blue-900/50 transition border-b border-white/5">Home</a>
                <a href="#" class="py-4 px-4 rounded-lg hover:bg-blue-900/50 transition border-b border-white/5">Consular Invitation</a>
                <a href="#" class="py-4 px-4 rounded-lg hover:bg-blue-900/50 transition border-b border-white/5">Visa Order</a>
                <a href="#" class="py-4 px-4 rounded-lg hover:bg-blue-900/50 transition border-b border-white/5">Create a Trip</a>
                <a href="#" class="py-4 px-4 rounded-lg hover:bg-blue-900/50 transition border-b border-white/5">Voyage Organisé</a>
                <a href="#" class="mt-6 bg-blue-600 text-center py-3 rounded-xl font-bold">Contact Us</a>
            </div>
        </div>
    </div>
    
    <div id="overlay" class="fixed inset-0 bg-black/60 hidden z-[65] backdrop-blur-sm"></div>
</nav>

<section class="relative h-screen w-full overflow-hidden">
    <img src="https://media.gemini.media/img/large/2018/4/10/2018_4_10_15_21_25_925.jpg" class="absolute inset-0 w-full h-full object-cover" alt="Hero Background">
    <div class="absolute inset-0 bg-black/40"></div> 
    
    <div class="relative h-full flex flex-col items-center justify-center text-center text-white px-4">
        <h1 class="text-5xl md:text-7xl font-bold mb-6 tracking-tight">استكشف العالم معنا</h1>
        <p class="text-lg md:text-xl max-w-2xl text-gray-200 mb-8">نقدم لك أفضل الخدمات القنصلية ورحلات السفر المنظمة لتجربة لا تُنسى</p>
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-full font-bold transition-all transform hover:scale-105 shadow-xl">
            ابدأ رحلتك الآن
        </button>
    </div>
</section>

<section id="contact" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        
        <div class="text-center mb-16">
            <div class="flex items-center justify-center space-x-4 mb-2">
                <span class="h-px w-12 bg-blue-900"></span>
                <span class="text-blue-900 font-bold uppercase tracking-widest text-sm">Contactez-nous</span>
                <span class="h-px w-12 bg-blue-900"></span>
            </div>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900">Contactez-nous pour toute question</h2>
        </div>

        <div class="flex flex-col lg:flex-row gap-12">
            
            <div class="lg:w-1/3 bg-white rounded-2xl shadow-xl p-8 flex flex-col items-center text-center border border-gray-100">
                <div class="mb-10 text-center">
                    <div class="text-blue-900 text-4xl mb-4 flex justify-center"><i class="fa-solid fa-location-dot"></i></div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Adresse</h3>
                    <p class="text-gray-500 text-sm">Alger center</p>
                </div>

                <div class="mb-10 text-center">
                    <div class="text-blue-900 text-4xl mb-4 flex justify-center"><i class="fa-solid fa-phone-volume"></i></div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Téléphone</h3>
                    <div class="flex flex-col space-y-1 text-gray-500 text-sm font-medium">
                        <span>0563.50.20.65</span><span>0662.36.36.35</span><span>0552.55.99.91</span>
                    </div>
                </div>

                <div class="mb-10 text-center">
                    <div class="text-blue-900 text-4xl mb-4 flex justify-center"><i class="fa-solid fa-envelope-open-text"></i></div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">E-mail</h3>
                    <p class="text-gray-500 text-sm italic">sweettravel.event@gmail.com</p>
                </div>

                <div class="pt-6 border-t border-gray-100 w-full">
                    <div class="text-[#1877F2] text-4xl mb-4 flex justify-center"><i class="fa-brands fa-facebook"></i></div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Suivez-nous</h3>
                    <a href="https://www.facebook.com/share/1Cv4Mpcomt/?mibextid=wwXIfr" target="_blank" class="inline-block bg-[#1877F2]/10 text-[#1877F2] px-6 py-2 rounded-full text-sm font-bold hover:bg-[#1877F2] hover:text-white transition">Facebook Page</a>
                </div>
            </div>

            <div class="lg:w-2/3">
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-slate-900 mb-2">Envoyez-nous un message</h3>
                    <p class="text-gray-500">نحن نتشرف باتصالكم وسنرد في أقرب وقت ممكن.</p>
                </div>

                <?php if($status == "success"): ?>
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-xl border border-green-200">Merci ! Votre message a été enregistré.</div>
                <?php elseif($status == "error"): ?>
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-xl border border-red-200">Erreur lors de l'envoi. Veuillez réessayer.</div>
                <?php endif; ?>

                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="nom" placeholder="Votre nom" required class="w-full px-5 py-4 rounded-xl border border-gray-200 focus:border-blue-500 outline-none transition">
                        <input type="email" name="email" placeholder="Votre e-mail" required class="w-full px-5 py-4 rounded-xl border border-gray-200 focus:border-blue-500 outline-none transition">
                    </div>
                    <input type="text" name="sujet" placeholder="Sujet" required class="w-full px-5 py-4 rounded-xl border border-gray-200 focus:border-blue-500 outline-none transition">
                    <textarea name="message" placeholder="Laissez votre message ici" rows="6" required class="w-full px-5 py-4 rounded-xl border border-gray-200 focus:border-blue-500 outline-none transition resize-none"></textarea>
                    
                    <button type="submit" name="submit_message" class="w-full bg-[#1a3673] hover:bg-blue-900 text-white font-bold py-4 rounded-xl transition shadow-lg transform hover:-translate-y-1">
                        Envoyer le message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="w-full px-4 mb-20">
    <div class="max-w-7xl mx-auto">
        <div class="relative w-full h-[450px] rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3198.2810724725223!2d3.1926551!3d36.7158103!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x128e519963608c2f%3A0xcb77669c88bdb743!2sSweet%20Travel%26Events!5e0!3m2!1sfr!2sdz!4v1770939271160!5m2!1sfr!2sdz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="absolute top-0 left-0 w-full h-full" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</section>

<script>
    const menuBtn = document.getElementById('mobile-menu-button');
    const closeBtn = document.getElementById('close-menu');
    const mobileMenu = document.getElementById('mobile-menu');
    const overlay = document.getElementById('overlay');

    function toggleMenu() {
        mobileMenu.classList.toggle('translate-x-full');
        overlay.classList.toggle('hidden');
    }

    menuBtn.addEventListener('click', toggleMenu);
    closeBtn.addEventListener('click', toggleMenu);
    overlay.addEventListener('click', toggleMenu);
</script>

</body>
</html>