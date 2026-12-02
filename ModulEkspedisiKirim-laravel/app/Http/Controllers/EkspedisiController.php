<?php

namespace App\Http\Controllers;

use App\Models\Ekspedisi;
use Illuminate\Http\Request;

class EkspedisiController extends Controller
{
    public function index()
    {
        return view('ekspedisi.index');
    }

    public function daftar()
    {
        $ekspedisi = Ekspedisi::orderByDesc('id')->get();

        return view('ekspedisi.daftar', compact('ekspedisi'));
    }

    public function rekap()
    {
        $total = Ekspedisi::count();
        $aktif = Ekspedisi::where('status', 'Aktif')->count();
        $nonaktif = Ekspedisi::where('status', 'Nonaktif')->count();
        $reguler = Ekspedisi::where('layanan', 'Reguler')->count();
        $express = Ekspedisi::where('layanan', 'Express')->count();
        $rataBiaya = Ekspedisi::avg('biaya');

        return view('ekspedisi.rekap', compact('total', 'aktif', 'nonaktif', 'reguler', 'express', 'rataBiaya'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|max:10',
            'nama' => 'required|max:50',
            'layanan' => 'required|in:Reguler,Express',
            'zona' => 'required|in:Zona 1,Zona 2,Zona 3',
            'estimasi' => 'required|integer|min:1',
            'biaya' => 'required|integer|min:0',
        ]);

        $data['status'] = 'Aktif';
        Ekspedisi::create($data);

        return redirect()->route('ekspedisi.daftar')->with('success', 'Data ekspedisi berhasil ditambahkan.');
    }

    public function edit(Ekspedisi $ekspedisi)
    {
        return view('ekspedisi.edit', compact('ekspedisi'));
    }

    public function update(Request $request, Ekspedisi $ekspedisi)
    {
        if ($request->user()->can('ubahTarif', $ekspedisi)) {
            // Admin: semua kolom boleh diubah
            $data = $request->validate([
                'kode' => 'required|max:10',
                'nama' => 'required|max:50',
                'layanan' => 'required|in:Reguler,Express',
                'zona' => 'required|in:Zona 1,Zona 2,Zona 3',
                'estimasi' => 'required|integer|min:1',
                'biaya' => 'required|integer|min:0',
                'status' => 'required|in:Aktif,Nonaktif',
            ]);
        } else {
            // Staf: kode dan biaya TIDAK ikut diproses
            $data = $request->validate([
                'nama' => 'required|max:50',
                'layanan' => 'required|in:Reguler,Express',
                'zona' => 'required|in:Zona 1,Zona 2,Zona 3',
                'estimasi' => 'required|integer|min:1',
                'status' => 'required|in:Aktif,Nonaktif',
            ]);
        }

        $ekspedisi->update($data);

        return redirect()->route('ekspedisi.daftar')->with('success', 'Data ekspedisi berhasil diperbarui.');
    }

    public function destroy(Ekspedisi $ekspedisi)
    {
        $ekspedisi->delete();

        return redirect()->route('ekspedisi.daftar')->with('success', 'Data ekspedisi berhasil dihapus.');
    }
}