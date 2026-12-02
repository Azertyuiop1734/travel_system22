<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معلومات الحساب البريدي | RIP Algerie Poste</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap');
        body { font-family: 'Tajawal', sans-serif; }
        /* ضمان عدم انقلاب الأرقام */
        .force-ltr { direction: ltr !important; display: inline-block; }
        .rip-card { transition: all 0.4s ease; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4 md:p-8 relative">

    <a href="#" onclick="history.back(); return false;" class="fixed top-6 right-6 z-50 flex items-center gap-2 bg-white shadow-xl px-5 py-2.5 rounded-2xl text-blue-900 font-bold text-sm hover:bg-blue-900 hover:text-white transition-all group border border-blue-50">
        <i class="fas fa-arrow-right transition-transform group-hover:translate-x-1"></i>
        <span>رجوع</span>
    </a>

    <div class="max-w-xl w-full">
        <div class="rip-card bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-gray-100">
            
            <div class="bg-[#0054a6] p-8 text-white relative overflow-hidden">
                <div class="relative z-10 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-black">بريد الجزائر</h1>
                        <p class="text-[10px] opacity-70 uppercase tracking-widest">Algerie Poste</p>
                    </div>
                    <i class="fas fa-landmark text-3xl opacity-40"></i>
                </div>
                <div class="absolute -right-10 -top-10 w-32 h-32 bg-white/10 rounded-full"></div>
            </div>

            <div class="p-8 space-y-8">
                <div class="text-center space-y-2">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-50 rounded-3xl text-blue-600 text-3xl mb-2">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <p class="text-blue-500 text-xs font-bold uppercase tracking-widest italic">الحساب الرسمي</p>
                    <h2 class="text-2xl font-black text-slate-800 uppercase">M. LOT ISMAIL</h2>
                </div>

                <div class="space-y-3">
                    <div class="flex justify-between items-center px-1">
                        <span class="text-xs font-bold text-slate-400">رقم الـ RIP الخاص بك</span>
                        <span class="text-[10px] text-green-600 bg-green-50 px-2 py-1 rounded-md font-bold">نشط</span>
                    </div>
                    
                    <div id="copy-trigger" onclick="copyValue()" class="w-full bg-slate-50 border-2 border-slate-100 p-6 rounded-[2rem] flex flex-col items-center justify-center gap-4 cursor-pointer hover:border-blue-400 hover:bg-blue-50/50 transition-all group">
                        <span id="rip-text" class="force-ltr text-2xl md:text-3xl font-mono font-bold text-slate-800 tracking-normal group-hover:scale-105 transition-transform">
                            007 99999 0023255992 62
                        </span>
                        
                        <div class="flex items-center gap-2 text-blue-600 font-bold text-sm bg-white px-4 py-2 rounded-xl shadow-sm">
                            <i id="copy-icon" class="fas fa-copy"></i>
                            <span>نسخ الرقم</span>
                        </div>
                    </div>
                    <div id="tooltip" class="text-center text-green-600 text-xs font-bold opacity-0 transition-opacity">تم النسخ بنجاح!</div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-slate-50 p-4 rounded-2xl">
                        <span class="block text-[10px] text-slate-400 font-bold mb-1">البلدية / المنطقة</span>
                        <p class="text-sm font-bold text-slate-700">BAB EZZOUAR</p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-2xl">
                        <span class="block text-[10px] text-slate-400 font-bold mb-1">الرمز البريدي</span>
                        <p class="text-sm font-bold text-slate-700">16024</p>
                    </div>
                </div>
            </div>

           
        </div>
    </div>

    <script>
        function copyValue() {
            const rip = document.getElementById('rip-text').innerText;
            const tooltip = document.getElementById('tooltip');
            const icon = document.getElementById('copy-icon');

            navigator.clipboard.writeText(rip).then(() => {
                tooltip.style.opacity = '1';
                icon.className = 'fas fa-check text-green-500';
                setTimeout(() => {
                    tooltip.style.opacity = '0';
                    icon.className = 'fas fa-copy';
                }, 2000);
            });
        }
    </script>
</body>
</html>