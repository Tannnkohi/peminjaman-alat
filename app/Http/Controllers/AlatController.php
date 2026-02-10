<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        $alat = Alat::latest()->get();

        return view('admin.alat.index', compact('alat'));
    }

    // ================= CREATE =================
    public function create()
    {
        return view('admin.alat.create');
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'stok' => 'required|integer',
            'kondisi' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('alat', 'public');
        } else {
            $path = null;
        }

        Alat::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'stok' => $request->stok,
            'kondisi' => $request->kondisi,
            'gambar' => $path,
        ]);

        return redirect()
            ->route('admin.alat.index')
            ->with('success', 'Alat berhasil ditambah');
    }

    // ================= EDIT =================
    public function edit(Alat $alat)
    {
        return view('admin.alat.edit', compact('alat'));
    }

    // ================= UPDATE =================
    public function update(Request $request, Alat $alat)
    {
        $request->validate([
            'nama' => 'required',
            'stok' => 'required|integer',
            'kondisi' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($request->hasFile('gambar')) {

            if ($alat->gambar) {
                Storage::disk('public')->delete($alat->gambar);
            }

            $path = $request->file('gambar')->store('alat', 'public');

            $alat->gambar = $path;
        }

        $alat->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'stok' => $request->stok,
            'kondisi' => $request->kondisi,
        ]);

        return redirect()
            ->route('admin.alat.index')
            ->with('success', 'Alat berhasil diupdate');
    }

    // ================= DELETE =================
    public function destroy(Alat $alat)
    {
        if ($alat->gambar) {
            Storage::disk('public')->delete($alat->gambar);
        }

        $alat->delete();

        return redirect()
            ->route('admin.alat.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
