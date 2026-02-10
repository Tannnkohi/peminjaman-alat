<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-LEND | Pinjam Alat Mudah</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* Base Setup */
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #F8FAFC; /* Abu-abu sangat muda biar card terlihat pop up */
        }

        /* Efek Kaca (Glassmorphism) untuk Navbar */
        .glass-effect { 
            background: rgba(255, 255, 255, 0.7); 
            backdrop-filter: blur(12px); 
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4); 
        }

        /* Custom Radius agar konsisten dengan tema Able Pro */
        .rounded-super { border-radius: 24px; }
        .rounded-mega { border-radius: 40px; }

        /* Animasi Glow pada Button */
        .btn-glow {
            transition: all 0.3s ease;
        }
        .btn-glow:hover {
            box-shadow: 0 10px 25px -5px rgba(37, 99, 235, 0.4);
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="antialiased overflow-x-hidden">

    <nav class="fixed w-full z-50 px-6 py-6">
        <div class="max-w-6xl mx-auto flex justify-between items-center glass-effect rounded-super px-8 py-4 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold shadow-lg shadow-blue-200">
                    E
                </div>
                <span class="font-extrabold text-xl tracking-tighter text-gray-800">E-LEND</span>
            </div>
            
            <div class="flex items-center space-x-6">
                <a href="{{ route('login') }}" class="text-sm font-bold text-gray-500 hover:text-blue-600 transition">Login</a>
                <a href="{{ route('register') }}" class="btn-glow bg-blue-600 text-white px-7 py-3 rounded-xl text-sm font-bold shadow-lg shadow-blue-100">
                    Mulai Pinjam
                </a>
            </div>
        </div>
    </nav>

    <main class="relative pt-48 pb-24 px-6">
        <div class="absolute top-0 right-0 -z-10 w-96 h-96 bg-blue-50 rounded-full blur-[120px] opacity-60"></div>
        <div class="absolute bottom-0 left-0 -z-10 w-80 h-80 bg-indigo-50 rounded-full blur-[100px] opacity-50"></div>

        <div class="max-w-4xl mx-auto text-center">
            <div class="inline-flex items-center space-x-2 px-4 py-2 bg-white rounded-full shadow-sm border border-gray-100 mb-8 animate-bounce">
                <span class="flex h-2 w-2 rounded-full bg-blue-600"></span>
                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Solusi Alat Praktikum</span>
            </div>

            <h1 class="text-6xl md:text-7xl font-black text-gray-900 mb-8 leading-[1.1] tracking-tight">
                Pinjam Alat Apapun<br>
                <span class="bg-gradient-to-r from-blue-600 to-indigo-500 bg-clip-text text-transparent">Hanya Sekali Klik.</span>
            </h1>

            <p class="text-gray-500 text-lg md:text-xl max-w-2xl mx-auto mb-12 leading-relaxed font-medium">
                Platform modern untuk memudahkan siswa dan guru meminjam peralatan praktikum secara transparan, teratur, dan otomatis.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-4">
                <button class="w-full sm:w-auto bg-gray-900 text-white px-10 py-5 rounded-2xl font-bold shadow-2xl hover:bg-black transition-all hover:-translate-y-1 active:scale-95">
                    Cek Katalog Alat
                </button>
                <button class="w-full sm:w-auto bg-white text-gray-600 border border-gray-100 px-10 py-5 rounded-2xl font-bold shadow-sm hover:bg-gray-50 transition-all active:scale-95">
                    Cara Kerja
                </button>
            </div>
        </div>
    </main>

    <section class="max-w-5xl mx-auto px-6 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-8 rounded-mega shadow-sm border border-gray-50 text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Unit Alat</p>
                <h4 class="text-3xl font-black text-gray-800">500+</h4>
            </div>
            <div class="bg-white p-8 rounded-mega shadow-sm border border-gray-50 text-center">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Peminjam</p>
                <h4 class="text-3xl font-black text-blue-600">1.2k+</h4>