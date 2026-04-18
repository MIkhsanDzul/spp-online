@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<header class="mb-10">
    <h2 class="text-3xl font-bold text-gray-900">Admin Dashboard</h2>
    <p class="text-gray-500 mt-1">Selamat datang kembali, berikut adalah ringkasan sistem hari ini.</p>
</header>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
        </div>
        <p class="text-gray-500 text-sm font-medium">Total Siswa</p>
        <h3 class="text-2xl font-bold text-gray-900">{{ \App\Models\Siswa::count() }}</h3>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <p class="text-gray-500 text-sm font-medium">Total Petugas</p>
        <h3 class="text-2xl font-bold text-gray-900">{{ \App\Models\User::count() }}</h3>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <p class="text-gray-500 text-sm font-medium">Pendapatan Bulan Ini</p>
        <h3 class="text-2xl font-bold text-gray-900">Rp {{ number_format(\App\Models\Pembayaran::whereMonth('tgl_bayar', now()->month)->sum('jumlah_bayar'), 0, ',', '.') }}</h3>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        </div>
        <p class="text-gray-500 text-sm font-medium">Transaksi Hari Ini</p>
        <h3 class="text-2xl font-bold text-gray-900">{{ \App\Models\Pembayaran::whereDate('tgl_bayar', now()->today())->count() }}</h3>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-lg font-bold text-gray-900">Transaksi Terbaru</h3>
        <a href="/pembayaran" class="text-indigo-600 text-sm font-bold hover:text-indigo-700">Lihat Semua &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold">
                <tr>
                    <th class="px-6 py-4">Siswa</th>
                    <th class="px-6 py-4">Bulan</th>
                    <th class="px-6 py-4">Tanggal Bayar</th>
                    <th class="px-6 py-4 text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach(\App\Models\Pembayaran::with('siswa')->latest()->take(5)->get() as $p)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">{{ $p->siswa->nama ?? 'Siswa Terhapus' }}</div>
                        <div class="text-xs text-gray-500">{{ $p->nisn }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $p->bulan_dibayar }} {{ $p->tahun_dibayar }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($p->tgl_bayar)->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-right font-bold text-indigo-600">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection