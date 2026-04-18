@extends('layouts.app')

@section('title', 'Transaksi Pembayaran')

@section('content')
<header class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
   <div>
        <h1 class="text-3xl font-bold text-gray-900">Data Pembayaran</h1>
        <p class="text-gray-500 mt-1">Kelola informasi identitas, kelas, dan pengaturan tarif SPP siswa.</p>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
        <form action="{{ route('pembayaran.index') }}" method="GET" class="relative w-full sm:w-72">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NISN..." 
                class="block w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 transition-colors shadow-sm">
            
            @if(request('search'))
                <a href="{{ route('pembayaran.index') }}" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-rose-500 transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </a>
            @endif
        </form>

        <a href="{{ route('pembayaran.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition flex items-center justify-center gap-2 flex-shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Pembayaran
        </a>
    </div>
</header>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-900 text-slate-400 text-xs uppercase font-bold tracking-wider">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Siswa</th>
                    <th class="px-6 py-4">Petugas</th>
                    <th class="px-6 py-4">Bulan/Tahun</th>
                    <th class="px-6 py-4">Tanggal Bayar</th>
                    <th class="px-6 py-4 text-right">Jumlah</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($pembayarans as $p)
                <tr class="hover:bg-indigo-50/30 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">{{ $p->siswa->nama ?? 'Siswa Terhapus' }}</div>
                        <div class="text-xs text-indigo-500 font-medium">{{ $p->nisn }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $p->petugas->name ?? 'Sistem' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $p->bulan_dibayar }} {{ $p->tahun_dibayar }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($p->tgl_bayar)->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('pembayaran.edit', $p->id) }}" class="text-amber-500 hover:text-amber-600 font-bold text-sm">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if(isset($pembayarans) && method_exists($pembayarans, 'hasPages') && $pembayarans->hasPages())
    <div class="p-6 border-t border-gray-100">
        {{ $pembayarans->links() }}
    </div>
    @endif
</div>
@endsection