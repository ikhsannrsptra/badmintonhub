<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::latest()->get();
        return view('admin.lapangan.index', compact('lapangans'));
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('lapangan', 'public');
        }

        Lapangan::create($data);

        return redirect()->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $lapangan = Lapangan::findOrFail($id);
        return view('admin.lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, $id)
    {
        $lapangan = Lapangan::findOrFail($id);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            if ($lapangan->gambar && Storage::disk('public')->exists($lapangan->gambar)) {
                Storage::disk('public')->delete($lapangan->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('lapangan', 'public');
        }

        $lapangan->update($data);

        return redirect()->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil diubah');
    }

    public function destroy($id)
    {
        $lapangan = Lapangan::findOrFail($id);

        if ($lapangan->gambar && Storage::disk('public')->exists($lapangan->gambar)) {
            Storage::disk('public')->delete($lapangan->gambar);
        }

        $lapangan->delete();

        return redirect()->route('lapangan.index')
            ->with('success', 'Data lapangan berhasil dihapus');
    }

    public function userIndex()
    {
        $lapangans = Lapangan::where('status', 'Aktif')->latest()->get();

        return view('user.lapangan.index', compact('lapangans'));
    }
}