<?php include "lang.php"; ?>
<!DOCTYPE html>
<html lang="fr"  >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
       <link rel="icon" type="image/x-icon" href="images/logo2.jpg">
    <title><?php echo $translations['Diversion Voyage - Home']; ?></title>
    <style>
        .swiper-button-next, .swiper-button-prev {
            color: white !important;
            background: rgba(255, 255, 255, 0.1);
            width: 50px !important;
            height: 50px !important;
            border-radius: 50%;
            backdrop-filter: blur(8px);
            transition: all 0.3s ease;
        }
        .swiper-button-next:hover, .swiper-button-prev:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }
        .swiper-button-next:after, .swiper-button-prev:after {
            font-size: 20px !important;
            font-weight: bold;
        }

        .sand-section {
            background-size: cover;
            background-position: center;
            padding-bottom: 60px;
        }
        .cardsSwiper { padding-bottom: 60px !important; padding-top: 20px !important; }
        .star-rating { color: #facc15; font-size: 10px; }

        .travel-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .travel-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .img-container { overflow: hidden; }
        .img-container img { transition: transform 0.5s ease; }
        .travel-card:hover .img-container img {
            transform: scale(1.1);
        }
        .btn-hover-effect {
            transition: all 0.3s ease;
        }
        .btn-hover-effect:hover {
            background-color: #48D1CC; 
            letter-spacing: 1px;
        }

        .nav-scrolled {
            background: rgba(0, 0, 0, 0.85) !important;
            height: 70px !important;
            backdrop-filter: blur(10px);
        }
        .nav-link-effect {
            position: relative;
        }
        .nav-link-effect::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: #48D1CC;
            transition: width 0.3s ease;
        }
        .nav-link-effect:hover::after {
            width: 100%;
        }
           .nav-link-effect:hover {
           color: #48D1CC;
        }
nav img {
    height: 55px;            
    padding: 6px 10px;         
    background: white;        
    border-radius: 20px;      
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); 
    transition: all 0.3s ease;
}

nav img:hover {
    transform: scale(1.08);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
}
.nav-link-effect-active {
    color: #48D1CC;
}

    </style>
    <html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</head>
<body class="bg-gray-100 overflow-x-hidden">

   <nav id="main-nav" class="backdrop-blur-md fixed w-full z-[60] top-0 text-white bg-black/20 border-b border-white/10 transition-all duration-300 h-20 flex items-center">
    <div class="max-w-7xl mx-auto px-4 w-full flex items-center justify-between">
        
        <!-- الشعار -->
        <div class="flex items-center  px-5 py-5">
            <img src="Sweet.jpg" alt="الشعار" class="h-12 w-auto object-contain rounded-xl shadow-sm">
        </div>
<div class="relative inline-block text-left" x-data="{ open: false }">
    
    <button type="button" 
            @click="open = !open" 
            @click.away="open = false" 
            class="flex items-center gap-1 px-2 py-2.5 bg-white border border-gray-200 rounded-2xl shadow-sm hover:border-[#48D1CC] transition-all duration-300 group focus:outline-none">
        
        <div class="p-1.5 rounded-lg bg-[#48D1CC]/10 group-hover:bg-[#48D1CC]/20 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#48D1CC]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
            </svg>
        </div>

        <span class="text-sm font-bold text-gray-700 mx-1">  
            <?php 
                echo $lang == 'ar' ? 'العربية' : ($lang == 'fr' ? 'Français' : 'English'); 
            ?>
        </span>

        <svg xmlns="http://www.w3.org/2000/svg" :class="{'rotate-180': open}" class="w-4 h-4 text-gray-400 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div x-show="open" 
         x-cloak
         x-transition
         class="absolute right-0 mt-3 w-52 origin-top-right bg-white border border-gray-100 rounded-2xl shadow-2xl z-50 overflow-hidden ring-1 ring-black ring-opacity-5">
        
        <div class="p-1.5 space-y-1">
            <?php 
            $languages = [
                'ar' => ['name' => 'العربية', 'flag' => '🇸🇦'],
                'en' => ['name' => 'English', 'flag' => '🇺🇸'],
                'fr' => ['name' => 'Français', 'flag' => '🇫🇷'],
            ];

            foreach ($languages as $code => $info): 
                $isActive = ($lang == $code);
            ?>
                <a href="?lang=<?php echo $code; ?>" 
                   @click="open = false" 
                   class="flex items-center justify-between px-4 py-3 text-sm rounded-xl transition-all 
                          <?php echo $isActive ? 'bg-[#48D1CC]/10 text-[#48D1CC] font-semibold' : 'text-gray-600 font-medium hover:bg-gray-50 hover:text-[#48D1CC]'; ?>">
                    
                    <span class="flex items-center gap-3">
                        <span><?php echo $info['flag']; ?></span> <?php echo $info['name']; ?>
                    </span>

                    <?php if ($isActive): ?>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#48D1CC]" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>


        <!-- القائمة الرئيسية (شاشات كبيرة) -->
        <div class="hidden lg:flex items-center h-full text-[11px] font-bold uppercase tracking-[0.15em]">
            
            <a href="index.php" class="nav-link-effect-active px-3 py-2 transition "><?php echo $translations['home']; ?></a>
            <a href="consular_invitation.php" class="nav-link-effect px-3 py-2 transition "><?php echo $translations['Consular invitation request']; ?></a>
            <a href="order_visa.php" class="nav-link-effect px-3 py-2 transition "><?php echo $translations['Visa request']; ?> </a>
            <a href="f3.php" class="nav-link-effect px-3 py-2 transition "> <?php echo $translations['Request status']; ?></a>
            <a href="trips.php" class="nav-link-effect px-3 py-2 transition "><?php echo $translations['Organized trips']; ?> </a>
            <a href="trips_booking.php" class="nav-link-effect nav-link-effect px-2 py-2 transition"> <?php echo $translations['Create a trip']; ?> </a>
             <a href="flight_bookings.php" class="nav-link-effect px-3 py-2 transition ">  <?php echo $translations['Flight ticket booking']; ?> </a>
        <a href="contact.php" 
   class="ml-6 bg-[#48D1CC] hover:bg-[#3ebbb9] text-white px-4 py-2.5 rounded-full transition duration-300 shadow-lg shadow-[#48D1CC]/30 transform hover:scale-105 active:scale-95 inline-block font-medium">
     <?php echo $translations['contact']; ?>
</a>

        </div>

        <!-- زر الموبايل -->
        <div class="lg:hidden">
            <button id="mobile-menu-button" class="w-11 h-11 flex items-center justify-center rounded-xl bg-white/10 hover:bg-white/20 transition-all">
                <i class="fa-solid fa-bars-staggered text-2xl"></i>
            </button>
        </div>
    </div>

    <!-- القائمة الجانبية للموبايل -->
    <div id="mobile-menu" class="fixed top-0 right-0 h-screen w-[280px] bg-slate-900/95 backdrop-blur-2xl transform translate-x-full transition-transform duration-500 ease-[cubic-bezier(0.4,0,0.2,1)] z-[100] shadow-[-10px_0_40px_rgba(0,0,0,0.5)] flex flex-col border-l border-white/10">
        
        <!-- العنوان -->
        <div class="flex-none p-6 border-b border-white/10 flex items-center justify-between bg-white/5">
            <span class="font-black tracking-tighter text-xl">Sweet Travel</span>
            <button id="close-menu" class="w-10 h-10 flex items-center justify-center rounded-full bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white transition-all">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <!-- الروابط -->
        <div class="flex-grow overflow-y-auto overflow-x-hidden px-4 py-8 space-y-3 custom-scrollbar">
            
            <!-- الصفحة الحالية: الرئيسية -->
          <a href="index.php" class="flex items-center  space-x-2 p-4 rounded-2xl bg-[#48D1CC] text-white shadow-xl shadow-[#48D1CC]/30 hover:bg-[#3ebbb9] transition-all transform hover:-translate-y-1">
    <span class="font-bold text-sm uppercase tracking-wide"><?php echo $translations['home']; ?></span>
</a>
            
           <a href="consular_invitation.php" 
   class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-[#48D1CC] hover:text-white hover:shadow-lg hover:shadow-[#48D1CC]/20 transition-all duration-300 group">
    
    <span class="font-medium text-sm uppercase tracking-wide">  <?php echo $translations['Consular invitation request']; ?></span>
    
</a>

           <a href="order_visa.php" 
   class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-[#48D1CC] hover:text-white hover:shadow-lg hover:shadow-[#48D1CC]/20 transition-all duration-300 group">
    <span class="font-medium text-sm uppercase tracking-wide"><?php echo $translations['Visa request']; ?> </span>
</a>

<a href="trips.php" 
   class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-[#48D1CC] hover:text-white hover:shadow-lg hover:shadow-[#48D1CC]/20 transition-all duration-300 group">
    <span class="font-medium text-sm uppercase tracking-wide">  <?php echo $translations['Flight ticket booking']; ?> </span>
</a>
<a href="flight_bookings.php" 
   class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-[#48D1CC] hover:text-white hover:shadow-lg hover:shadow-[#48D1CC]/20 transition-all duration-300 group">
    <span class="font-medium text-sm uppercase tracking-wide"><?php echo $translations['Organized trips']; ?> </span>
</a>
   <a href="trips_booking.php" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-white/5 hover:text-[#48D1CC] transition-all group">
                    <span class="font-medium text-sm uppercase tracking-wide"> <?php echo $translations['Create a trip']; ?>   </span>
                </a>
<a href="f3.php" 
   class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-[#48D1CC] hover:text-white hover:shadow-lg hover:shadow-[#48D1CC]/20 transition-all duration-300 group">
    <span class="font-medium text-sm uppercase tracking-wide"> <?php echo $translations['Request status']; ?> </span>
</a>
        </div>

        <!-- زر الاتصال -->
        <div class="p-6 bg-black/20 border-t border-white/10">
    <a href="contact.php" 
       class="w-full bg-gradient-to-r from-[#48D1CC]  text-white font-bold py-4 rounded-2xl flex items-center justify-center gap-3 shadow-lg shadow-blue-500/20 hover:shadow-[#48D1CC]/40 active:scale-95 transition-all duration-300 group">
        
        <i class="fa-solid fa-comment-dots group-hover:rotate-12 transition-transform"></i> 
        <span> <?php echo $translations['contact']; ?></span>
    </a>
</div>
    </div>

    <!-- الخلفية -->
    <div id="overlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden z-[90] transition-all duration-500"></div>
</nav>

    <div class="swiper mySwiper w-full h-screen">
        <div class="swiper-wrapper">
            <div class="swiper-slide relative">
                <img src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?q=80&w=1920" class="absolute inset-0 w-full h-full object-cover" alt="Hero 1">
                <div class="absolute inset-0 bg-black/40"></div> 
                <div class="relative h-full flex flex-col items-center justify-center text-center text-white px-4">
                    <p class="uppercase tracking-[0.2em] text-xs md:text-sm font-bold mb-4 flex items-center">
                        <span class="mr-2">🌍</span> <?php echo $translations['Best travel agency in Algeria']; ?>
                    </p>
                    <h1 class="text-5xl md:text-8xl font-bold mb-6"> <?php echo $translations['Do you want to leave?']; ?></h1>
                    <p class="max-w-3xl text-sm md:text-lg text-gray-200 mb-10 leading-relaxed">
                      <?php echo $translations['We offer you a unique travel experience with diverse and comprehensive services.']; ?>✈️✨
                    </p>
                  
                </div>
            </div>

            <div class="swiper-slide relative">
                <img src="https://images.unsplash.com/photo-1544644181-1484b3fdfc62?q=80&w=1920" class="absolute inset-0 w-full h-full object-cover" alt="Hero 2">
                <div class="absolute inset-0 bg-black/40"></div>
                <div class="relative h-full flex flex-col items-center justify-center text-center text-white px-4">
                    <h1 class="text-5xl md:text-8xl font-bold mb-6"><?php echo $translations['Discover the world']; ?> </h1>
                    <p class="max-w-2xl text-lg mb-8 text-gray-200"><?php echo $translations['Explore unique travel destinations and create unforgettable memories.']; ?> </p>
                 
                </div>
            </div>

            <div class="swiper-slide relative">
                <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=1920" class="absolute inset-0 w-full h-full object-cover" alt="Hero 3">
                <div class="absolute inset-0 bg-black/40"></div>
                <div class="relative h-full flex flex-col items-center justify-center text-center text-white px-4">
                    <h1 class="text-5xl md:text-8xl font-bold mb-6"> <?php echo $translations['An endless adventure']; ?> </h1>
                    <p class="max-w-2xl text-lg mb-8 text-gray-200"><?php echo $translations['Get ready for your next big adventure with us.']; ?> </p>
                 
                </div>
            </div>
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

   <section class="sand-section relative z-40">
        <div class="max-w-[1440px] mx-auto px-4">
            <div class="-mt-32 relative">
                <div class="swiper cardsSwiper">
                    <div class="swiper-wrapper">
                        
                        <div class="swiper-slide travel-card bg-white rounded-xl shadow-2xl flex flex-col h-full overflow-hidden">
                            <div class="img-container relative h-56">
                                <img src="https://cdn.al-ain.com/lg/images/2017/11/26/104-131936-most-beautiful-tourist-places-morocco_700x400.png" class="w-full h-full object-cover">
                                <div class="absolute top-4 right-4 bg-blue-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase"> <?php echo $translations['Special offer']; ?>  </div>
                            </div>
                            <div class="p-5 flex-grow">
                                <h3 class="font-bold text-[15px] text-gray-800 mb-2 leading-tight hover:text-blue-700 transition"><?php echo $translations['Organized trip to Tunisia – Golf Residence Hotel…']; ?> </h3>
                                <div class="star-rating mb-3">
                                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
                                </div>
                                <div class="flex items-center justify-between">
                                    <p class="text-pink-600 font-bold text-[11px] uppercase tracking-wider">🌸 <?php echo $translations['Don’t miss the offer!']; ?> </p>
                                    <span class="text-blue-900 font-black text-lg">350€</span>
                                </div>
                            </div>
                            <div class="flex bg-[#48D1CC]">
                                <a href="#" class="btn-hover-effect w-[40%] text-center py-4 text-[11px] text-white font-bold uppercase border-l border-white/10"><?php echo $translations['Details']; ?></a>
                                <a href="#" class="btn-hover-effect w-[60%] text-center py-4 text-[11px] text-white font-bold uppercase flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-calendar-check"></i>  <?php echo $translations['Book Now']; ?>
                                </a>
                            </div>
                        </div>

                        <div class="swiper-slide travel-card bg-white rounded-xl shadow-2xl flex flex-col h-full overflow-hidden">
                            <div class="img-container relative h-56">
                                <img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?q=80&w=600" class="w-full h-full object-cover">
                            </div>
                            <div class="p-5 flex-grow">
                                <h3 class="font-bold text-[15px] text-gray-800 mb-2 leading-tight"> <?php echo $translations['Complete relaxation on the beach']; ?> </h3>
                                <div class="star-rating mb-3"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                <p class="text-pink-600 font-bold text-[11px] uppercase tracking-wider">🌸 <?php echo $translations['Golf Residence Hotel']; ?> </p>
                            </div>
                            <div class="flex bg-[#48D1CC]">
                                <a href="#" class="btn-hover-effect w-[40%] text-center py-4 text-[11px] text-white font-bold uppercase border-l border-white/10"><?php echo $translations['Details']; ?> </a>
                                <a href="#" class="btn-hover-effect w-[60%] text-center py-4 text-[11px] text-white font-bold uppercase"><i class="fa-solid fa-calendar-check"></i> <?php echo $translations['Book Now']; ?></a>
                            </div>
                        </div>

                        <div class="swiper-slide travel-card bg-white rounded-xl shadow-2xl flex flex-col h-full overflow-hidden">
                            <div class="img-container relative h-56">
                                <img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?q=80&w=600" class="w-full h-full object-cover">
                                <div class="absolute top-4 left-4 bg-yellow-500 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase italic"><?php echo $translations['Luxury']; ?></div>
                            </div>
                            <div class="p-5 flex-grow">
                                <h3 class="font-bold text-[15px] text-gray-800 mb-2 leading-tight">❤️ <?php echo $translations['A dream stay in Dubai']; ?> </h3>
                                <div class="star-rating mb-3"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                <p class="text-gray-500 text-xs line-clamp-2 leading-relaxed">     <?php echo $translations['Flight + 4-star Riviera Hotel. An unforgettable experience in the heart of the UAE.']; ?> </p>
                            </div>
                            <div class="flex bg-[#48D1CC]">
                                <a href="#" class="btn-hover-effect w-[40%] text-center py-4 text-[11px] text-white font-bold uppercase border-l border-white/10"><?php echo $translations['Details']; ?></a>
                                <a href="#" class="btn-hover-effect w-[60%] text-center py-4 text-[11px] text-white font-bold uppercase">  <i class="fa-solid fa-calendar-check"></i><?php echo $translations['Book Now']; ?></a>
                            </div>
                        </div>

                        <div class="swiper-slide travel-card bg-white rounded-xl shadow-2xl flex flex-col h-full overflow-hidden">
                            <div class="img-container relative h-56">
                                <img src="https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?q=80&w=600" class="w-full h-full object-cover">
                            </div>
                            <div class="p-5 flex-grow">
                                <h3 class="font-bold text-[15px] text-gray-800 mb-2 leading-tight">🎈<?php echo $translations['Don’t miss the offer!']; ?></h3>
                                <div class="star-rating mb-3"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                                <p class="text-pink-600 font-bold text-[11px] uppercase tracking-wider">🌸  <?php echo $translations['A magical escape to Turkey']; ?> </p>
                            </div>
                            <div class="flex bg-[#48D1CC]">
                                <a href="#" class="btn-hover-effect w-[40%] text-center py-4 text-[11px] text-white font-bold uppercase border-l border-white/10"><?php echo $translations['Details']; ?></a>
                                <a href="#" class="btn-hover-effect w-[60%] text-center py-4 text-[11px] text-white font-bold uppercase"> <i class="fa-solid fa-calendar-check"></i> <?php echo $translations['Book Now']; ?></a>
                            </div>
                        </div>

                        <div class="swiper-slide travel-card bg-white rounded-xl shadow-2xl flex flex-col h-full overflow-hidden">
                            <div class="img-container relative h-56">
                                <img src="https://images.unsplash.com/photo-1473580044384-7ba9967e16a0?q=80&w=600" class="w-full h-full object-cover">
                            </div>
                            <div class="p-5 flex-grow">
                                <h3 class="font-bold text-[15px] text-gray-800 mb-2 leading-tight">🌵 <?php echo $translations['Adventure in the Algerian desert']; ?>  </h3>
                                <div class="star-rating mb-3"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                               <p class="text-pink-600 font-bold text-[11px] uppercase tracking-wider">🌸   <?php echo $translations['Don’t miss the offer!']; ?></p>
                            </div>
                            <div class="flex bg-[#48D1CC]">
                                <a href="#" class="btn-hover-effect w-[40%] text-center py-4 text-[11px] text-white font-bold uppercase border-l border-white/10"><?php echo $translations['Details']; ?></a>
                                <a href="#" class="btn-hover-effect w-[60%] text-center py-4 text-[11px] text-white font-bold uppercase"><i class="fa-solid fa-calendar-check"></i> <?php echo $translations['Book Now']; ?></a>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </section>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">

<style>
    /* تطبيق الخط والاتجاه على كامل القسم */
    .services-section {
        font-family: 'Cairo', sans-serif;
        direction: rtl;
    }
</style>

<section class="services-section py-20 bg-gray-50/50" dir="ltr">
    <div class="max-w-7xl mx-auto px-6 text-left"> <div class="text-center mb-16">
            <p class="uppercase tracking-[0.3em] text-[#FFA500] text-[10px] font-black mb-2 opacity-90">— <?php echo $translations['Our Services']; ?> —</p>
            <h2 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight"><?php echo $translations['Our Most Requested Services']; ?></h2>
            <div class="h-1 w-16 bg-[#FFA500] mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <a href="trips.php" class="group bg-white p-6 rounded-2xl border border-[#48D1CC]/10 shadow-sm hover:shadow-xl hover:shadow-[#48D1CC]/10 hover:-translate-y-1 transition-all duration-300 flex flex-row items-start gap-4 text-left">
                <div class="w-12 h-12 flex-shrink-0 bg-[#48D1CC]/10 rounded-xl flex items-center justify-center text-[#48D1CC] text-xl border border-[#48D1CC]/20 transition-transform group-hover:scale-110">
                    <i class="fa-solid fa-suitcase-rolling"></i>
                </div>
                <div class="flex-grow">
                    <h3 class="font-bold text-slate-800 mb-2 group-hover:text-[#48D1CC] transition-colors text-lg"><?php echo $translations['Ready-made organized trips']; ?></h3>
                    <p class="text-gray-500 text-sm leading-relaxed"><?php echo $translations['Enjoy our comprehensive and carefully prepared travel programs designed to meet your expectations.']; ?></p>
                </div>
            </a>

            <a href="order_visa.php" class="group bg-white p-6 rounded-2xl border border-[#48D1CC]/10 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-row items-start gap-4 text-left">
                <div class="w-12 h-12 flex-shrink-0 bg-[#48D1CC]/10 rounded-xl flex items-center justify-center text-[#48D1CC] text-xl border border-[#48D1CC]/20 transition-transform group-hover:scale-110">
                    <i class="fa-solid fa-passport"></i>
                </div>
                <div class="flex-grow">
                    <h3 class="font-bold text-slate-800 mb-2 group-hover:text-[#48D1CC] text-lg"><?php echo $translations['Visa application']; ?></h3>
                    <p class="text-gray-500 text-sm leading-relaxed"><?php echo $translations['Comprehensive visa processing services for various international destinations, delivered with speed and professionalism.']; ?></p>
                </div>
            </a>

            <a href="consular_invitation.php" class="group bg-white p-6 rounded-2xl border border-[#48D1CC]/10 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-row items-start gap-4 text-left">
                <div class="w-12 h-12 flex-shrink-0 bg-[#48D1CC]/10 rounded-xl flex items-center justify-center text-[#48D1CC] text-xl border border-[#48D1CC]/20 transition-transform group-hover:scale-110">
                    <i class="fa-solid fa-file-signature"></i>
                </div>
                <div class="flex-grow">
                    <h3 class="font-bold text-slate-800 mb-2 group-hover:text-[#48D1CC] text-lg"><?php echo $translations['Consular invitation letter request']; ?></h3>
                    <p class="text-gray-500 text-sm leading-relaxed"><?php echo $translations['Securing the official invitations required for your consular procedures with complete reliability.']; ?></p>
                </div>
            </a>

            <a href="trips_booking.php" class="group bg-white p-6 rounded-2xl border border-[#48D1CC]/10 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-row items-start gap-4 text-left">
                <div class="w-12 h-12 flex-shrink-0 bg-[#48D1CC]/10 rounded-xl flex items-center justify-center text-[#48D1CC] text-xl border border-[#48D1CC]/20 transition-transform group-hover:scale-110">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <div class="flex-grow">
                    <h3 class="font-bold text-slate-800 mb-2 group-hover:text-[#48D1CC] text-lg"><?php echo $translations['Create a customized trip']; ?></h3>
                    <p class="text-gray-500 text-sm leading-relaxed"><?php echo $translations['Design your own travel program and customize every detail of your trip just as you’ve dreamed.']; ?></p>
                </div>
            </a>

            <a href="flight_bookings.php" class="group bg-white p-6 rounded-2xl border border-[#48D1CC]/10 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-row items-start gap-4 text-left">
                <div class="w-12 h-12 flex-shrink-0 bg-[#48D1CC]/10 rounded-xl flex items-center justify-center text-[#48D1CC] text-xl border border-[#48D1CC]/20 transition-transform group-hover:scale-110">
                    <i class="fa-solid fa-plane-departure"></i>
                </div>
                <div class="flex-grow">
                    <h3 class="font-bold text-slate-800 mb-2 group-hover:text-[#48D1CC] text-lg"><?php echo $translations['Flight ticket booking']; ?></h3>
                    <p class="text-gray-500 text-sm leading-relaxed"><?php echo $translations['The best flight deals on all airlines at competitive prices.']; ?></p>
                </div>
            </a>

            <a href="payment.php" class="group bg-white p-6 rounded-2xl border border-[#FFA500]/10 shadow-sm hover:shadow-xl hover:shadow-[#FFA500]/10 hover:-translate-y-1 transition-all duration-300 flex flex-row items-start gap-4 border-dashed border-2 border-[#FFA500]/20 text-left">
                <div class="w-12 h-12 flex-shrink-0 bg-[#FFA500]/10 rounded-xl flex items-center justify-center text-[#FFA500] text-xl border border-[#FFA500]/20 transition-transform group-hover:rotate-12">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <div class="flex-grow">
                    <h3 class="font-bold text-slate-800 mb-2 group-hover:text-[#FFA500] text-lg transition-colors"><?php echo $translations['Online payment']; ?></h3>
                    <p class="text-gray-500 text-sm leading-relaxed"><?php echo $translations['For online payment, after your request has been processed, please transfer the required amount to one of our accounts and send the payment receipt to our WhatsApp account.']; ?></p>
                </div>
            </a>

        </div>
    </div>
</section>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", {
            loop: true,
            effect: "fade",
            fadeEffect: { crossFade: true },
            autoplay: { delay: 5000, disableOnInteraction: false },
            navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
        });

        new Swiper(".cardsSwiper", {
            slidesPerView: 1,
            spaceBetween: 25,
            loop: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
                dynamicBullets: true,
            },
            autoplay: {
                delay: 4000,
                disableOnInteraction: true,
            },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
                1280: { slidesPerView: 4 }
            }
        });

        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        const closeBtn = document.getElementById('close-menu');
        const overlay = document.getElementById('overlay');
        const nav = document.getElementById('main-nav');

        function toggleMenu() {
            menu.classList.toggle('translate-x-full');
            overlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        }

        btn.addEventListener('click', toggleMenu);
        closeBtn.addEventListener('click', toggleMenu);
        overlay.addEventListener('click', toggleMenu);

        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                nav.classList.add('nav-scrolled');
            } else {
                nav.classList.remove('nav-scrolled');
            }
        });
    </script>
</body>
</html>