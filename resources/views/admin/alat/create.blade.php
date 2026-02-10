<x-app-layout>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Tambah Alat
    </h2>
</x-slot>

<div class="p-6">

<form action="{{ route('admin.alat.store') }}"
      method="POST"
      enctype="multipart/form-data">

@csrf

<input type="text" name="nama" placeholder="Nama"
 class="border p-2 w-full mb-2">

<textarea name="deskripsi"
 class="border p-2 w-full mb-2"
 placeholder="Deskripsi"></textarea>

<input type="number" name="stok"
 class="border p-2 w-full mb-2">

<input type="text" name="kondisi"
 class="border p-2 w-full mb-2">

<input type="file" name="gambar"
 class="border p-2 w-full mb-2">

<button type="submit"
 class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
    Simpan
</button>


</form>

</div>

</x-app-layout>
