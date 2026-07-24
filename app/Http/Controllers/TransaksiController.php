<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with('mobil')->latest()->paginate(10);
        return view('transaksis.index', compact('transaksis'));
    }

    public function create()
    {
        $mobils = Mobil::orderBy('merek')->get();
        return view('transaksis.create', compact('mobils'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mobil_id' => 'required|exists:mobils,id',
            'nama_pelanggan' => 'required|string|max:150',
            'no_hp_pelanggan' => 'required|string|max:20',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'total_biaya' => 'required|numeric|min:0',
            'status' => 'required|in:berjalan,selesai,dibatalkan',
        ]);

        Transaksi::create($validated);

        return redirect()->route('transaksis.index')->with('success', 'Data transaksi berhasil ditambahkan.');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load('mobil');
        return view('transaksis.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        $mobils = Mobil::orderBy('merek')->get();
        return view('transaksis.edit', compact('transaksi', 'mobils'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'mobil_id' => 'required|exists:mobils,id',
            'nama_pelanggan' => 'required|string|max:150',
            'no_hp_pelanggan' => 'required|string|max:20',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'total_biaya' => 'required|numeric|min:0',
            'status' => 'required|in:berjalan,selesai,dibatalkan',
        ]);

        $transaksi->update($validated);

        return redirect()->route('transaksis.index')->with('success', 'Data transaksi berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('transaksis.index')->with('success', 'Data transaksi berhasil dihapus.');
    }
}
