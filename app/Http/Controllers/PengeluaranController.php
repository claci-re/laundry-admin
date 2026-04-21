<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index()
    {
        // Menggunakan paginate(10) dan urutan terbaru berdasarkan ID agar data yang baru input langsung di atas
        $pengeluaran = Pengeluaran::orderBy('id', 'desc')->paginate(10);

        return view('pengeluaran.index', compact('pengeluaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required',
            'nominal' => 'required|numeric',
        ]);

        Pengeluaran::create($request->all());

        return back()->with('success', 'Pengeluaran berhasil disimpan!');
    }

    public function destroy($id)
    {
        Pengeluaran::findOrFail($id)->delete();
        return back();
    }
}
