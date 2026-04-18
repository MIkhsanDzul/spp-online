@extends('layouts.app')

@section('title', 'Manajemen Metode Pembayaran')

@section('content')
<header class="flex flex-col lg:flex-row lg:items-end justify-between mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Metode Pembayaran</h1>
        <p class="text-gray-500 mt-1">Kelola daftar bank dan akun e-wallet untuk transaksi SPP.</p>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
        <form action="{{ route('metode-pembayaran.index') }}" method="GET" class="relative w-full sm:w-72">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari bank atau metode..." 
                class="block w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
        </form>

        <a href="{{ route('metode-pembayaran.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Metode
        </a>
    </div>
</header>

<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-900 text-slate-400 text-xs uppercase font-bold tracking-wider">
                <tr>
                    <th class="px-6 py-5">Nama Bank / Provider</th>
                    <th class="px-6 py-5">Kategori Metode</th>
                    <th class="px-6 py-5">Nomor Rekening / Value</th>
                    <th class="px-6 py-5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($metodes as $m)
                <tr class="hover:bg-indigo-50/30 transition-colors">
                    <td class="px-6 py-4 font-bold text-gray-900">{{ $m->nama_bank }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg font-semibold border border-indigo-100">
                            {{ $m->nama_metode }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-mono text-sm text-gray-600">{{ $m->nomor_rekening }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('metode-pembayaran.edit', $m->id) }}" class="px-3 py-1.5 bg-amber-50 text-amber-600 hover:bg-amber-100 border border-amber-200 rounded-lg font-bold text-sm transition-colors">
                                Edit
                            </a>
                            <form action="{{ route('metode-pembayaran.destroy', $m->id) }}" method="POST" class="form-delete">
                                @csrf @method('DELETE')
                                <button type="button" class="px-3 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 rounded-lg font-bold text-sm transition-colors btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-16 text-center text-gray-500">Belum ada metode pembayaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session("success") }}', timer: 2500, showConfirmButton: false });
        @endif

        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                Swal.fire({
                    title: 'Hapus Metode?',
                    text: "Transaksi yang menggunakan metode ini mungkin akan terpengaruh.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e11d48',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => { if (result.isConfirmed) this.closest('form').submit(); });
            });
        });
    });
</script>
@endsection