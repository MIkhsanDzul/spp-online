<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Spp;
use Illuminate\Http\Request;


class SiswaController extends Controller
{
    public function index(Request $request)
    {
        // Tangkap kata kunci pencarian dari URL (?search=...)
        $search = $request->input('search');

        // Ambil data siswa beserta relasi, urutkan dari yang terbaru
        $siswas = Siswa::with(['kelas', 'spp'])
            ->when($search, function ($query, $search) {
                // Cari berdasarkan Nama atau NISN
                return $query->where('nama', 'like', "%{$search}%")
                             ->orWhere('nisn', 'like', "%{$search}%");
            })
            ->latest('created_at')
            ->paginate(10) // Tampilkan 10 data per halaman
            ->withQueryString(); // Mempertahankan parameter pencarian saat ganti halaman

        return view('siswa.index', compact('siswas'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $spps = Spp::all();
        return view('siswa.create', compact('kelas', 'spps'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|size:10|unique:siswas,nisn',
            'nis' => 'required|size:8|unique:siswas,nis',
            'nama' => 'required|string|max:35',
            'id_kelas' => 'required|exists:kelas,id',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:13',
            'id_spp' => 'required|exists:spps,id',
        ], [
            'nisn.unique' => 'NISN ini sudah terdaftar!',
            'nis.unique' => 'NIS ini sudah terdaftar!',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function edit($nisn)
    {
        $siswa = Siswa::findOrFail($nisn);
        $kelas = Kelas::all();
        $spps = Spp::all();
        return view('siswa.edit', compact('siswa', 'kelas', 'spps'));
    }

    public function update(Request $request, $nisn)
    {
        $siswa = Siswa::findOrFail($nisn);

        $request->validate([
            'nisn' => 'required|size:10|unique:siswas,nisn,'.$nisn.',nisn',
            'nis' => 'required|size:8|unique:siswas,nis,'.$nisn.',nisn',
            'nama' => 'required|string|max:35',
            'id_kelas' => 'required|exists:kelas,id',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:13',
            'id_spp' => 'required|exists:spps,id',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy($nisn)
    {
        $siswa = Siswa::findOrFail($nisn);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}