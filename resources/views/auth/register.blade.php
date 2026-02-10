<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-LEND | Daftar Akun</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #F8FAFC; 
        }

        .shadow-soft {
            box-shadow: 0 20px 50px -12px rgba(37, 99, 235, 0.1);
        }

        .input-focus:focus {
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        /* Custom Scrollbar untuk Form Panjang */
        ::-webkit-scrollbar {
            width: 5px;
        }
        ::-webkit-scrollbar-thumb {
            background: #E2E8F0;
            border-radius: 10px;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex items-center justify-center p-6 overflow-x-hidden">

    <div class="absolute top-0 left-0 -z-10 w-96 h-96 bg-blue-50 rounded-full blur-[120px] opacity-60"></div>
    <div class="absolute bottom-0 right-0 -z-10 w-80 h-80 bg-indigo-50 rounded-full blur-[100px] opacity-50"></div>

    <div class="bg-white rounded-[40px] shadow-soft w-full max-w-[900px] border border-white flex flex-col md:flex-row overflow-hidden relative z-10">
        
        <div class="md:w-5/12 bg-gradient-to-br from-blue-600 to-indigo-700 p-12 text-white flex flex-col justify-between">
            <div>
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-xl font-black mb-8 border border-white/20">
                    E
                </div>
                <h3 class="text-3xl font-black leading-tight mb-4 tracking-tight">Bergabung dengan E-LEND.</h3>
                <p class="text-blue-100 text-sm leading-relaxed opacity-80 font-medium">
                    Daftarkan akunmu untuk mendapatkan akses penuh ke katalog alat sekolah dan mulai lakukan peminjaman secara instan.
                </p>
            </div>
            
            <div class="mt-12">
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center border border-white/10 text-xs">✔</div>
                    <p class="text-xs font-bold tracking-wide">Update Stok Real-time</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center border border-white/10 text-xs">✔</div>
                    <p class="text-xs font-bold tracking-wide">Approval Cepat & Transparan</p>
                </div>
            </div>
        </div>

        <div class="md:w-7/12 p-10 md:p-14">
            <div class="mb-10">
                <h2 class="text-2xl font-black text-gray-900 tracking-tight">Buat Akun Baru</h2>
                <p class="text-gray-400 font-medium text-sm mt-1">Lengkapi detail di bawah untuk mendaftar</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Andi Wijaya" 
                        class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-sm font-semibold text-gray-700 placeholder-gray-300 focus:bg-white input-focus transition-all outline-none">
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">Email Sekolah</label>
                    <input type="email" name="email" required placeholder="andi@sekolah.sch.id" 
                        class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-sm font-semibold text-gray-700 placeholder-gray-300 focus:bg-white input-focus transition-all outline-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">Password</label>
                        <input type="password" name="password" required placeholder="••••••••" 
                            class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-sm font-semibold text-gray-700 placeholder-gray-300 focus:bg-white input-focus transition-all outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">Konfirmasi</label>
                        <input type="password" name="password_confirmation" required placeholder="••••••••" 
                            class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl text-sm font-semibold text-gray-700 placeholder-gray-300 focus:bg-white input-focus transition-all outline-none">
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-gray-900 text-white py-4 rounded-2xl font-black text-sm shadow-xl hover:bg-black hover:-translate-y-1 active:scale-95 transition-all uppercase tracking-[0.2em]">
                        Daftar Akun
                    </button>
                </div>
            </form>

            <div class="mt-10 text-center">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600 hover:underline ml-1">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>

</body>
</html>