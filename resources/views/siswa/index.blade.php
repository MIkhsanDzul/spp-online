@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<header class="flex flex-col lg:flex-row lg:items-end justify-between mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Data Siswa</h1>
        <p class="text-gray-500 mt-1">Kelola informasi identitas, kelas, dan pengaturan tarif SPP siswa.</p>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
        <form action="{{ route('siswa.index') }}" method="GET" class="relative w-full sm:w-72">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NISN..." 
                class="block w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 transition-colors shadow-sm">
            
            @if(request('search'))
                <a href="{{ route('siswa.index') }}" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-rose-500 transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </a>
            @endif
        </form>

        <a href="{{ route('siswa.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition flex items-center justify-center gap-2 flex-shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Siswa
        </a>
    </div>
</header>

<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-900 text-slate-400 text-xs uppercase font-bold tracking-wider">
                <tr>
                    <th class="px-6 py-5">Identitas Siswa</th>
                    <th class="px-6 py-5">Kelas</th>
                    <th class="px-6 py-5">No. Telepon</th>
                    <th class="px-6 py-5">Tarif SPP</th>
                    <th class="px-6 py-5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($siswas as $siswa)
                <tr class="hover:bg-indigo-50/30 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900 text-base">{{ $siswa->nama }}</div>
                        <div class="text-xs text-indigo-500 font-semibold tracking-wide mt-0.5">NISN: {{ $siswa->nisn }}</div>
                    </td>
                    
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <span class="bg-gray-100 border border-gray-200 text-gray-700 px-3 py-1 rounded-lg font-semibold">
                            {{ $siswa->kelas->nama_kelas ?? 'Tanpa Kelas' }}
                        </span>
                    </td>
                    
                    <td class="px-6 py-4 text-sm text-gray-600 font-medium">
                        {{ $siswa->no_telp }}
                    </td>
                    
                    <td class="px-6 py-4">
                        <div class="font-bold text-emerald-600">Rp {{ number_format($siswa->spp->nominal ?? 0, 0, ',', '.') }}</div>
                        <div class="text-xs text-gray-400 font-medium mt-0.5">Tahun {{ $siswa->spp->tahun ?? '-' }}</div>
                    </td>
                    
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('siswa.edit', $siswa->nisn) }}" class="px-3 py-1.5 bg-amber-50 text-amber-600 hover:bg-amber-100 border border-amber-200 rounded-lg font-bold text-sm transition-colors">
                                Edit
                            </a>
                            
                            <form action="{{ route('siswa.destroy', $siswa->nisn) }}" method="POST" class="inline-block form-delete">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="px-3 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 rounded-lg font-bold text-sm transition-colors btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-16 text-center">
                        <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-gray-100">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Data Siswa</h3>
                        <p class="text-gray-500 text-sm">Silakan klik tombol "Tambah Siswa" di kanan atas untuk memulai.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($siswas) && method_exists($siswas, 'hasPages') && $siswas->hasPages())
    <div class="p-6 border-t border-gray-100 bg-gray-50/30">
        {{ $siswas->links() }}
    </div>
    @endif
</div>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Alert Sukses
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("success") }}',
                timer: 2500,
                showConfirmButton: false
            });
        @endif

        // 2. Alert Konfirmasi Hapus
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                let form = this.closest('form');
                Swal.fire({
                    title: 'Hapus Data Siswa?',
                    text: "Semua riwayat pembayaran yang terkait dengan siswa ini akan ikut terhapus secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e11d48', // rose-600
                    cancelButtonColor: '#94a3b8', // slate-400
                    confirmButtonText: 'Ya, Hapus Data!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endsection