<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Pembayaran;
use App\Models\User;
use App\Models\MetodePembayaran;

class ParentController extends Controller
{
    // Fungsi bantuan untuk mendapatkan data siswa yang sedang "login"
    private function getAuthSiswa()
    {
        // 1. Ambil data user yang sedang login dari sistem JWT
        $authUser = auth()->guard('siswa')->user();

        // 2. Ambil data lengkapnya beserta relasi Kelas dan SPP
        return Siswa::with(['kelas', 'spp'])->where('nisn', $authUser->nisn)->firstOrFail();
    }

    public function dashboard()
    {
    
        $siswa = $this->getAuthSiswa();

        // 1. Ambil nama dan kelas
        $studentName = $siswa->nama;
        $studentClass = $siswa->kelas->nama_kelas;

        // 2. Cek bulan apa saja yang sudah dibayar
        $bulanDibayar = Pembayaran::where('nisn', $siswa->nisn)
                                  ->pluck('bulan_dibayar')
                                  ->toArray();

        // 3. Logika Sederhana mencari tagihan bulan ini
        // Daftar bulan SPP standar (bisa disesuaikan dari Juli - Juni)
        $semuaBulan = ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'];
        
        $unpaidMonth = 'Lunas Semua';
        $outstandingBalance = 0;

        foreach ($semuaBulan as $bulan) {
            if (!in_array($bulan, $bulanDibayar)) {
                $unpaidMonth = $bulan . ' ' . date('Y');
                $outstandingBalance = $siswa->spp->nominal;
                break; // Hentikan di bulan pertama yang belum dibayar
            }
        }

        // 4. Hitung total yang sudah dibayar tahun ini
        $totalTerbayar = Pembayaran::where('nisn', $siswa->nisn)->sum('jumlah_bayar');
        $jumlahBulanTerbayar = count($bulanDibayar);

        return view('dashboard-parent', compact(
            'studentName',
            'studentClass',
            'unpaidMonth',
            'outstandingBalance',
            'totalTerbayar',
            'jumlahBulanTerbayar'
        ));
    }

    public function history()
    {
        $siswa = $this->getAuthSiswa();

        $payments = Pembayaran::where('nisn', $siswa->nisn)
                              ->orderBy('tgl_bayar', 'desc')
                              ->get();

        return view('payment-history', compact('payments'));
    }

    public function detail($monthId)
    {
        $siswa = $this->getAuthSiswa();

        $studentName = $siswa->nama;
        $studentClass = $siswa->kelas->nama_kelas;
        
        // Memecah parameter monthId (contoh: "april-2026")
        $parts = explode('-', $monthId);
        $paymentMonth = ucfirst($parts[0] ?? 'Tidak diketahui');
        $paymentYear = $parts[1] ?? date('Y');

        // Nominal dari tabel SPP (Data Ril)
        $tuitionFee = $siswa->spp->nominal;
        
        // Data ini bisa di-hardcode dulu jika tabelnya belum ada, 
        // atau dihapus dari Blade jika Ukom hanya mewajibkan murni SPP
        $administrationFee = 0; 
        $libraryFee = 0;
        $facilityFee = 0;
        
        // Tanggal jatuh tempo biasanya tanggal 10 setiap bulan
        $dueDate = '10 ' . $paymentMonth . ' ' . $paymentYear;

        $metodePembayaran = MetodePembayaran::all(); // Ambil semua metode pembayaran untuk ditampilkan di detail

        return view('payment-detail', compact(
            'studentName',
            'studentClass',
            'paymentMonth',
            'paymentYear',
            'tuitionFee',
            'administrationFee',
            'libraryFee',
            'facilityFee',
            'dueDate',
            'metodePembayaran'
        ));
    }

   public function process(Request $request)
    {
        // 1. Validasi data yang dikirim dari form hidden
        $request->validate([
            'bulan_dibayar' => 'required|string',
            'tahun_dibayar' => 'required|string',
            'jumlah_bayar'  => 'required|numeric',
        ]);

        // 2. Ambil data siswa yang sedang login
        $siswa = auth()->guard('siswa')->user();

        // 3. CEK KEAMANAN: Pastikan bulan ini belum dibayar sebelumnya
        $cekPembayaran = Pembayaran::where('nisn', $siswa->nisn)
                                   ->where('bulan_dibayar', $request->bulan_dibayar)
                                   ->where('tahun_dibayar', $request->tahun_dibayar)
                                   ->first();

        if ($cekPembayaran) {
            // Jika sudah pernah bayar, tolak dan kembalikan ke dashboard
            return redirect()->route('parent.dashboard')->with('error', 'Tagihan bulan ' . $request->bulan_dibayar . ' sudah lunas!');
        }

        // 4. Cari Petugas Default (Karena ini dibayar online oleh sistem, kita pinjam ID Admin/Petugas pertama di database)
        // Jika tabel petugas kamu membolehkan null, ini bisa diisi null.
        $petugasSistem = User::first();

        // 5. INSERT KE TABEL PEMBAYARAN
        Pembayaran::create([
            'id_petugas'    => $petugasSistem ? $petugasSistem->id : 1, // Pinjam ID petugas
            'id_metode'     => $request->payment_method_id,
            'nisn'          => $siswa->nisn,
            'tgl_bayar'     => now(), // Tanggal dan jam saat ini
            'bulan_dibayar' => $request->bulan_dibayar,
            'tahun_dibayar' => $request->tahun_dibayar,
            'id_spp'        => $siswa->id_spp, // Mengacu pada tarif SPP siswa tersebut
            'jumlah_bayar'  => $request->jumlah_bayar,
        ]);

        // 6. Redirect kembali ke dashboard dengan pesan sukses
        return redirect()->route('parent.dashboard')->with('success', 'Pembayaran SPP Bulan ' . $request->bulan_dibayar . ' Berhasil!');
    }
}