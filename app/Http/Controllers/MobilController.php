<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    public function index()
    {
        $mobils = Mobil::latest()->paginate(10);
        return view('mobils.index', compact('mobils'));
    }

    public function create()
    {
        return view('mobils.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'merek' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'tahun' => 'required|integer|min:1980|max:' . (date('Y') + 1),
            'plat_nomor' => 'required|string|max:20|unique:mobils,plat_nomor',
            'harga_sewa_per_hari' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,disewa,maintenance',
        ]);

        Mobil::create($validated);

        return redirect()->route('mobils.index')->with('success', 'Data mobil berhasil ditambahkan.');
    }

    public function show(Mobil $mobil)
    {
        $mobil->load('transaksis');
        return view('mobils.show', compact('mobil'));
    }

    public function edit(Mobil $mobil)
    {
        return view('mobils.edit', compact('mobil'));
    }

    public function update(Request $request, Mobil $mobil)
    {
        $validated = $request->validate([
            'merek' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'tahun' => 'required|integer|min:1980|max:' . (date('Y') + 1),
            'plat_nomor' => 'required|string|max:20|unique:mobils,plat_nomor,' . $mobil->id,
            'harga_sewa_per_hari' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,disewa,maintenance',
        ]);

        $mobil->update($validated);

        return redirect()->route('mobils.index')->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function destroy(Mobil $mobil)
    {
        $mobil->delete();
        return redirect()->route('mobils.index')->with('success', 'Data mobil berhasil dihapus.');
    }
}
