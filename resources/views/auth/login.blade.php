<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-LEND | Masuk Akun</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #F8FAFC; 
        }

        /* Custom shadow senada dengan Landing Page */
        .shadow-soft {
            box-shadow: 0 20px 50px -12px rgba(37, 99, 235, 0.1);
        }

        /* Efek Input Modern */
        .input-focus:focus {
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
    </style>
</head>
<body class="antialiased overflow-hidden">

    <div class="relative min-h-screen flex items-center justify-center p-6">
        <div class="absolute top-0 right-0 -z-10 w-96 h-96 bg-blue-50 rounded-full blur-[120px] opacity-60"></div>
        <div class="absolute bottom-0 left-0 -z-10 w-80 h-80 bg-indigo-50 rounded-full blur-[100px] opacity-50"></div>

        <div class="bg-white rounded-[40px] shadow-soft p-10 md:p-12 w-full max-w-[460px] border border-white relative z-10">
            <div class="text-center mb-10">
                <div class="w-16 h-16 bg-blue-600 rounded-[22px] flex items-center justify-center text-white text-3xl font-black mx-auto mb-6 shadow-lg shadow-blue-200">
                    E
                </div>
                <h2 class="text-3xl font-black text-gray-900 tracking-tight">Masuk Akun</h2>
                <p class="text-gray-400 font-medium text-sm mt-2">Silakan masuk untuk akses dashboard admin</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">Alamat Email</label>
                    <input type="email" name="email" required placeholder="admin@e-lend.com" 
                        class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-sm font-semibold text-gray-700 placeholder-gray-300 focus:bg-white input-focus transition-all outline-none">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">Password</label>
                    <input type="password" name="password" required placeholder="••••••••" 
                        class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-sm font-semibold text-gray-700 placeholder-gray-300 focus:bg-white input-focus transition-all outline-none">
                </div>

                <div class="flex items-center justify-between px-1">
                    <label class="flex items-center space-x-2 cursor-pointer group">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded-md border-gray-200 text-blue-600 focus:ring-blue-100 transition">
                        <span class="text-xs font-bold text-gray-400 group-hover:text-gray-600 transition">Ingat saya</span>
                    </label>
                    <a href="#" class="text-xs font-bold text-blue-600 hover:text-blue-700 transition">Lupa sandi?</a>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black text-sm shadow-xl shadow-blue-100 hover:bg-blue-700 hover:-translate-y-1 active:scale-95 transition-all uppercase tracking-[0.2em]">
                    Sign In
                </button>
            </form>

            <div class="mt-10 text-center">
                <p class="text-xs font-bold text-gray-300 uppercase tracking-widest">
                    Belum punya akses? <a href="{{ route('register') }}" class="text-blue-600 hover:underline ml-1">Hubungi Admin</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>