<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    public function index()
    {
        $jenisSampah = JenisSampah::latest()->paginate(10);

        return view('admin.jenis-sampah.index', compact('jenisSampah'));
    }

    public function create()
    {
        return view('admin.jenis-sampah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:jenis_sampah,nama',
            'harga_per_kg' => 'required|numeric|min:0',
        ]);

        JenisSampah::create($validated);

        return redirect()->route('admin.jenis-sampah.index')
            ->with('success', 'Jenis sampah berhasil ditambahkan.');
    }

    public function edit(JenisSampah $jenisSampah)
    {
        return view('admin.jenis-sampah.edit', compact('jenisSampah'));
    }

    public function update(Request $request, JenisSampah $jenisSampah)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:jenis_sampah,nama,' . $jenisSampah->id,
            'harga_per_kg' => 'required|numeric|min:0',
        ]);

        $jenisSampah->update($validated);

        return redirect()->route('admin.jenis-sampah.index')
            ->with('success', 'Jenis sampah berhasil diperbarui.');
    }

    public function destroy(JenisSampah $jenisSampah)
    {
        try {
            $jenisSampah->delete();

            return redirect()->route('admin.jenis-sampah.index')
                ->with('success', 'Jenis sampah berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.jenis-sampah.index')
                ->with('error', 'Jenis sampah tidak bisa dihapus karena sudah digunakan dalam transaksi setoran.');
        }
    }
}