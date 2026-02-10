<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Alat
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded p-6">

                <form action="{{ route('admin.alat.update', $alat->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <!-- Nama -->
                    <div class="mb-4">
                        <label class="block font-medium">Nama Alat</label>

                        <input type="text"
                               name="nama"
                               value="{{ $alat->nama }}"
                               class="w-full border rounded p-2"
                               required>
                    </div>

                    <!-- Stok -->
                    <div class="mb-4">
                        <label class="block font-medium">Stok</label>

                        <input type="number"
                               name="stok"
                               value="{{ $alat->stok }}"
                               class="w-full border rounded p-2"
                               required>
                    </div>

                    <!-- Gambar Lama -->
                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Gambar Sekarang
                        </label>

                        @if($alat->gambar)
                            <img src="{{ asset('storage/'.$alat->gambar) }}"
                                 width="120"
                                 class="rounded mb-2">
                        @else
                            <p class="text-gray-500">Belum ada gambar</p>
                        @endif
                    </div>

                    <!-- Upload Baru -->
                    <div class="mb-4">
                        <label class="block font-medium">
                            Ganti Gambar (Opsional)
                        </label>

                        <input type="file"
                               name="gambar"
                               class="w-full border p-2 rounded">
                    </div>

                    <!-- Button -->
                    <div class="flex gap-2">

                        <button type="submit"
                                class="bg-green-600 text-white px-4 py-2 rounded">
                            Update
                        </button>

                        <a href="{{ route('admin.alat.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded">
                            Kembali
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>
