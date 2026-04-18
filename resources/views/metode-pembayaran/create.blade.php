@extends('layouts.app')

@section('title', 'Tambah Metode Pembayaran')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Tambah Metode Pembayaran</h2>
            <p class="text-gray-500 text-sm mt-1">Daftarkan akun bank atau e-wallet baru untuk menerima pembayaran.</p>
        </div>
        <a href="{{ route('metode-pembayaran.index') }}" class="px-4 py-2 bg-white border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition shadow-sm">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
        <form action="{{ route('metode-pembayaran.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Bank / Provider</label>
                    <input type="text" name="nama_bank" required placeholder="Contoh: BCA, Mandiri, GoPay" 
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Kategori Metode</label>
                    <select name="nama_metode" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 transition">
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="E-Wallet">E-Wallet</option>
                        <option value="Tunai">Tunai / Loket</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nomor Rekening / Nomor HP (Value)</label>
                    <input type="text" name="nomor_rekening" required placeholder="Masukkan nomor rekening atau nomor akun" 
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 font-mono transition">
                </div>
            </div>

            <div class="flex justify-end pt-6 border-t border-gray-100">
                <button type="submit" class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-lg hover:bg-indigo-700 transition">
                    Simpan Metode Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection