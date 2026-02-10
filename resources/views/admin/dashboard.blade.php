<x-admin-layout>

    {{-- STYLE KHUSUS DASHBOARD --}}
    <x-slot name="head">
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            .sidebar-active {
                background: #EFF6FF;
                color: #2563EB;
                border-radius: 20px;
                font-weight: 800;
                box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
            }
            .card-premium {
                background: white;
                border-radius: 40px;
                box-shadow: 0 20px 50px -12px rgba(37, 99, 235, 0.05);
            }
        </style>
    </x-slot>

    {{-- ⬇️ SEMUA KODE DASHBOARD ADMIN KAMU --}}
    <div class="flex min-h-screen overflow-hidden">
        <!-- SIDEBAR -->
        <!-- MAIN CONTENT -->
    </div>

</x-admin-layout>
