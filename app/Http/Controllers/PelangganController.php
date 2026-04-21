<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Layanan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        // Menghitung jumlah transaksi dan total berat secara real-time
        $pelanggans = Pelanggan::withCount('transaksis as total_transaksi')
            ->withSum('transaksis as total_kg', 'qty')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    // Mencari yang BERAWALAN (LIKE 'A%')
                    $q->where('nama', 'LIKE', "{$search}%")
                        ->orWhere('nomor_hp', 'LIKE', "{$search}%");
                });
            })
            ->latest()
            ->paginate(50)
            ->withQueryString(); // Menjaga filter search saat pindah halaman

        return view('pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        $layanans = Layanan::all();
        return view('pelanggan.create', compact('layanans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_hp' => 'required|string|max:20',
            'layanan_id' => 'nullable|exists:layanans,id',
        ]);

        Pelanggan::create($request->all());

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    public function edit(Pelanggan $pelanggan)
    {
        $layanans = Layanan::all();
        return view('pelanggan.edit', compact('pelanggan', 'layanans'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_hp' => 'required|string|max:20',
            'layanan_id' => 'nullable|exists:layanans,id',
        ]);

        $pelanggan->update($request->all());

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan diperbarui!');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan dihapus!');
    }
}
