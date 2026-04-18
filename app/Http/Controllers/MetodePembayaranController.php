<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MetodePembayaran;

class MetodePembayaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $metodes = MetodePembayaran::when($search, function ($query, $search) {
            return $query->where('nama_bank', 'like', "%{$search}%")
                         ->orWhere('nama_metode', 'like', "%{$search}%");
        })
        ->paginate(10)
        ->withQueryString();

        return view('metode-pembayaran.index', compact('metodes'));
    }

    public function create()
    {
        return view('metode-pembayaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_metode' => 'required|string|max:255',
            'nama_bank' => 'required|string|max:255',
            'nomor_rekening' => 'required|string|max:255',
        ]);

        MetodePembayaran::create($request->all());

        return redirect()->route('metode-pembayaran.index')->with('success', 'Metode pembayaran baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $metodePembayaran = MetodePembayaran::findOrFail($id);
        return view('metode-pembayaran.edit', compact('metodePembayaran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_metode' => 'required|string|max:255',
            'nama_bank' => 'required|string|max:255',
            'nomor_rekening' => 'required|string|max:255',
        ]);

        $metode = MetodePembayaran::findOrFail($id);
        $metode->update($request->all());

        return redirect()->route('metode-pembayaran.index')->with('success', 'Metode pembayaran berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $metode = MetodePembayaran::findOrFail($id);
        $metode->delete();

        return redirect()->route('metode-pembayaran.index')->with('success', 'Metode pembayaran berhasil dihapus!');
    }
}