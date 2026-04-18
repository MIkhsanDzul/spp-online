@extends('layouts.app')

@section('title', 'Edit Pembayaran')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<style>
    .ts-control { border-radius: 0.75rem !important; padding: 0.75rem 1rem !important; border-color: #e5e7eb !important; background-color: #f9fafb !important; font-size: 1rem !important; }
    .ts-control.focus { border-color: #6366f1 !important; box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2) !important; background-color: #ffffff !important; }
</style>

<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Edit Pembayaran</h2>
            <p class="text-gray-500 text-sm mt-1">Ubah data pembayaran manual dari siswa melalui Petugas/Kasir.</p>
        </div>
        <a href="{{ route('pembayaran.index') }}" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition-all shadow-sm">
            <span>&larr; Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ route('pembayaran.update', $pembayaran->id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Cari Siswa (Nama / NISN / Kelas)</label>
                    <select id="pilih-siswa" name="nisn" required placeholder="Ketik nama, NISN, atau kelas..." autocomplete="off">
                        <option value="{{ $pembayaran->siswa->nisn }}">{{ $pembayaran->siswa->nisn }} - {{ $pembayaran->siswa->nama }} ({{ $pembayaran->siswa->kelas->nama_kelas ?? 'Kelas Dihapus' }})</option>
                        @foreach($siswas as $s)
                            @if($s->nisn != $pembayaran->siswa->nisn)
                                <option value="{{ $s->nisn }}">{{ $s->nisn }} - {{ $s->nama }} ({{ $s->kelas->nama_kelas ?? 'Kelas Dihapus' }})</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Bulan Dibayar</label>
                    <select name="bulan_dibayar" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition">
                        @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $bulan)
                            <option value="{{ $bulan }}" {{ $pembayaran->bulan_dibayar == $bulan ? 'selected' : '' }}>{{ $bulan }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Tahun Dibayar</label>
                    <input type="number" name="tahun_dibayar" value="{{ date('Y') }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Jumlah Bayar (Rp)</label>
                    <input type="number" name="jumlah_bayar" required placeholder="Contoh: 850000" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition font-bold text-lg text-indigo-600">
                    <p class="text-xs text-gray-500 mt-2">*Masukkan angka saja tanpa titik/koma.</p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Metode Pembayaran</label>
                    <select name="id_metode_pembayaran" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition">
                        <option value="" disabled selected>-- Pilih Metode Pembayaran --</option>
                        @foreach($metodePembayarans as $m)
                            <option value="{{ $m->id }}">{{ $m->nama_metode }} - {{ $m->nama_bank }} ({{ $m->nomor_rekening }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex justify-end pt-6 border-t border-gray-100">
                <button type="submit" class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        new TomSelect("#pilih-siswa",{
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            },
            placeholder: "Ketik nama, NISN, atau kelas...",
        });
    });
</script>
@endsection
