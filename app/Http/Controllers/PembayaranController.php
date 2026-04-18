<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\MetodePembayaran;

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $pembayarans = Pembayaran::with(['siswa', 'petugas'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('siswa', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                })->orWhere('nisn', 'like', "%{$search}%");
            })
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        $metodePembayarans = MetodePembayaran::all(); 

        return view('pembayaran.index', compact('pembayarans', 'metodePembayarans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil semua data siswa untuk ditampilkan di dropdown form
        $siswas = Siswa::with('kelas')->get();
        $metodePembayarans = MetodePembayaran::all(); // Ambil data metode pembayaran untuk dropdown
        
        return view('pembayaran.create', compact('siswas', 'metodePembayarans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nisn'          => 'required|exists:siswas,nisn',
            'bulan_dibayar' => 'required|string',
            'tahun_dibayar' => 'required|string',
            'jumlah_bayar'  => 'required|numeric',
        ]);

        // Cek apakah siswa ini sudah bayar di bulan dan tahun yang sama
        $cekPembayaran = Pembayaran::where('nisn', $request->nisn)
                                   ->where('bulan_dibayar', $request->bulan_dibayar)
                                   ->where('tahun_dibayar', $request->tahun_dibayar)
                                   ->first();

        if ($cekPembayaran) {
            return redirect()->back()->with('error', 'Transaksi Gagal! Siswa ini sudah membayar SPP untuk bulan ' . $request->bulan_dibayar . ' ' . $request->tahun_dibayar);
        }

        // Ambil id_spp dari data siswa yang dipilih
        $siswa = Siswa::where('nisn', $request->nisn)->first();

        Pembayaran::create([
            'id_petugas'    => auth()->id(), // Mengambil ID admin/petugas yang sedang login
            'nisn'          => $request->nisn,
            'tgl_bayar'     => now(),
            'bulan_dibayar' => $request->bulan_dibayar,
            'tahun_dibayar' => $request->tahun_dibayar,
            'id_spp'        => $siswa->id_spp,
            'jumlah_bayar'  => $request->jumlah_bayar,
        ]);

        return redirect()->route('pembayaran.index')->with('success', 'Transaksi pembayaran berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Fitur show biasanya jarang dipakai jika di index sudah jelas, bisa dikosongkan dulu
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $siswas = Siswa::with('kelas')->get(); // Tetap kirim data siswa jika ingin mengubah siswa

        $metodePembayarans = MetodePembayaran::all(); // Kirim data metode pembayaran untuk dropdown
        
        
        return view('pembayaran.edit', compact('pembayaran', 'siswas', 'metodePembayarans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nisn'          => 'required|exists:siswas,nisn',
            'bulan_dibayar' => 'required|string',
            'tahun_dibayar' => 'required|string',
            'jumlah_bayar'  => 'required|numeric',
        ]);

        $pembayaran = Pembayaran::findOrFail($id);

        // Cek duplikasi pembayaran (kecuali untuk data yang sedang diedit ini sendiri)
        $cekPembayaran = Pembayaran::where('nisn', $request->nisn)
                                   ->where('bulan_dibayar', $request->bulan_dibayar)
                                   ->where('tahun_dibayar', $request->tahun_dibayar)
                                   ->where('id', '!=', $id)
                                   ->first();

        if ($cekPembayaran) {
            return redirect()->back()->with('error', 'Update Gagal! Terdapat data pembayaran yang sama di bulan dan tahun tersebut.');
        }

        $siswa = Siswa::where('nisn', $request->nisn)->first();

        $pembayaran->update([
            // Biasanya id_petugas tidak diubah saat edit agar ketahuan siapa yang pertama kali input, 
            // tapi kita update siapa yang terakhir mengedit
            'id_petugas'    => auth()->id(), 
            'nisn'          => $request->nisn,
            'bulan_dibayar' => $request->bulan_dibayar,
            'tahun_dibayar' => $request->tahun_dibayar,
            'id_spp'        => $siswa->id_spp,
            'jumlah_bayar'  => $request->jumlah_bayar,
        ]);

        return redirect()->route('pembayaran.index')->with('success', 'Data transaksi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')->with('success', 'Data transaksi berhasil dihapus!');
    }
}