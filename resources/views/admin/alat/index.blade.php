
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #F8FAFC; 
        }

        /* Nav & Card Style dari Landing Page */
        .glass-effect { 
            background: rgba(255, 255, 255, 0.7); 
            backdrop-filter: blur(12px); 
            border: 1px solid rgba(255, 255, 255, 0.4); 
        }

        .rounded-mega { border-radius: 40px; }
        
        /* Table Row Hover senada dengan Button Glow */
        .table-row-hover {
            transition: all 0.2s ease;
        }
        .table-row-hover:hover {
            background-color: rgba(37, 99, 235, 0.03);
            transform: scale(1.005);
        }

        /* Button Black ala "Cek Katalog" */
        .btn-dark-landing {
            background-color: #111827;
            transition: all 0.3s ease;
        }
        .btn-dark-landing:hover {
            background-color: #000000;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>

    <div class="flex min-h-screen">
        <aside class="w-72 bg-white border-r border-gray-100 hidden lg:flex flex-col sticky top-0 h-screen">
            <div class="p-8 flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold shadow-lg">E</div>
                <span class="font-extrabold text-xl tracking-tighter text-gray-800 uppercase">E-LEND</span>
            </div>
            </aside>

        <main class="flex-1 p-8 lg:p-12 relative">
            <div class="absolute top-0 right-0 -z-10 w-96 h-96 bg-blue-50 rounded-full blur-[120px] opacity-60"></div>
            <div class="absolute bottom-0 left-0 -z-10 w-80 h-80 bg-indigo-50 rounded-full blur-[100px] opacity-50"></div>

            <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 space-y-4 md:space-y-0">
                <div>
                    <div class="inline-flex items-center space-x-2 px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-[10px] font-black uppercase tracking-widest mb-3">
                        📂 Inventaris Sistem
                    </div>
                    <h2 class="text-4xl font-black text-gray-900 tracking-tight leading-tight">Data Alat Praktikum</h2>
                </div>
                
                <a href="{{ route('admin.alat.create') }}" class="btn-dark-landing text-white px-8 py-4 rounded-2xl font-bold text-sm shadow-xl flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Alat Baru
                </a>
            </div>

            <div class="bg-white/80 backdrop-blur-md rounded-mega shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-white p-6 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left">
                                <th class="px-6 py-4 text-[11px] font-black text-gray-400 uppercase tracking-widest">No</th>
                                <th class="px-6 py-4 text-[11px] font-black text-gray-400 uppercase tracking-widest">Visual</th>
                                <th class="px-6 py-4 text-[11px] font-black text-gray-400 uppercase tracking-widest">Informasi Alat</th>
                                <th class="px-6 py-4 text-[11px] font-black text-gray-400 uppercase tracking-widest text-center">Stok</th>
                                <th class="px-6 py-4 text-[11px] font-black text-gray-400 uppercase tracking-widest text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($alat as $item)
                            <tr class="table-row-hover group">
                                <td class="px-6 py-6 font-bold text-gray-400">#{{ $loop->iteration }}</td>
                                <td class="px-6 py-6">
                                    <div class="w-16 h-16 rounded-2xl overflow-hidden bg-gray-50 border border-gray-100 shadow-sm transition group-hover:scale-110">
                                        @if($item->gambar)
                                            <img src="{{ asset('storage/'.$item->gambar) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path></svg>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-6">
                                    <p class="font-extrabold text-gray-800 text-lg uppercase tracking-tight">{{ $item->nama }}</p>
                                    <p class="text-xs text-gray-400 font-medium">Updated: {{ $item->updated_at->format('d M Y') }}</p>
                                </td>
                                <td class="px-6 py-6 text-center font-black">
                                    <span class="inline-block px-4 py-2 bg-blue-50 text-blue-600 rounded-xl text-sm">
                                        {{ $item->stok }} <span class="text-[10px] opacity-50 uppercase tracking-widest ml-1">Pcs</span>
                                    </span>
                                </td>
                                <td class="px-6 py-6 text-right">
                                    <div class="flex justify-end space-x-2">
                                        <a href="{{ route('admin.alat.edit', $item->id) }}" class="p-3 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <form action="{{ route('admin.alat.destroy', $item->id) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Hapus data?')" class="p-3 bg-rose-50 text-rose-500 rounded-xl hover:bg-rose-500 hover:text-white transition shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 font-bold tracking-widest uppercase italic">
                                    Belum ada data alat praktikum
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>