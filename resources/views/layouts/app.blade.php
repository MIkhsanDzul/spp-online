<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi SPP - Ikushiro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-50 font-sans antialiased text-gray-900">
    <div class="flex min-h-screen">
        
        <aside class="w-64 bg-slate-900 text-slate-300 fixed h-full shadow-2xl z-20 flex flex-col">
            <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center text-white font-bold">
                        S
                    </div>
                    <h1 class="text-xl font-bold text-white tracking-wide">SPP Online</h1>
                </div>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <p class="px-2 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Menu Utama</p>
                
                <a href="/dashboard" class="flex items-center gap-3 py-2.5 px-4 rounded-lg hover:bg-slate-800 hover:text-white transition-colors {{ request()->is('dashboard') ? 'bg-indigo-600 text-white shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Dashboard</span>
                </a>

                <a href="/siswa" class="flex items-center gap-3 py-2.5 px-4 rounded-lg hover:bg-slate-800 hover:text-white transition-colors {{ request()->is('siswa*') ? 'bg-indigo-600 text-white shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span>Data Siswa</span>
                </a>

                <a href="/pembayaran" class="flex items-center gap-3 py-2.5 px-4 rounded-lg hover:bg-slate-800 hover:text-white transition-colors {{ request()->is('pembayaran*') ? 'bg-indigo-600 text-white shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    <span>Transaksi</span>
                </a>

                <a href="/metode-pembayaran" class="flex items-center gap-3 py-2.5 px-4 rounded-lg hover:bg-slate-800 hover:text-white transition-colors {{ request()->is('metode-pembayaran*') ? 'bg-indigo-600 text-white shadow-lg' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-1m-4-4h.01M7 16h.01M11 16h.01M15 16h.01M7 20h.01M11 20h.01M15 20h.01"></path></svg>
                    <span>Metode Pembayaran</span>
                </a>
            </nav>

            <div class="p-4 bg-slate-950 border-t border-slate-800">
                <button onclick="handleLogout()" class="w-full flex items-center gap-3 py-2.5 px-4 rounded-lg text-slate-300 hover:bg-red-500 hover:text-white transition-all group">
                    <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span class="font-medium">Logout</span>
                </button>
            </div>
        </aside>

        <div class="flex-1 ml-64 flex flex-col min-h-screen">
            
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 sticky top-0 z-10">
                <div>
                    <h2 class="text-lg font-semibold text-gray-700">@yield('title', 'Administrator Panel')</h2>
                </div>
                
                <div class="flex items-center gap-4">
                    <button class="p-2 text-gray-400 hover:text-indigo-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </button>
                    
                    <div class="h-8 w-px bg-gray-200"></div>

                    <div class="flex items-center gap-3">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-bold text-gray-700 leading-none">Petugas TU</p>
                            <p class="text-xs text-gray-500 mt-1">Sistem SPP</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold border-2 border-white shadow-sm">
                            P
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-8">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </main>
            
            <footer class="p-6 text-center text-sm text-gray-500">
                &copy; {{ date('Y') }} SPP Online by <a href="https://github.com/IkhsanDzul" target="_blank" class="text-indigo-600 hover:text-indigo-700 transition">Ikhsan Dzul</a>. All rights reserved.
            </footer>
        </div>
    </div>

    <script>
        async function handleLogout() {
            try {
                // Menambahkan SweetAlert Loading agar user tahu sistem sedang bekerja
                Swal.fire({
                    title: 'Memproses Logout...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                const response = await fetch('/logout', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });

                if (response.ok) {
                    window.location.href = '/'; 
                } else {
                    Swal.fire('Gagal!', 'Terjadi kesalahan saat logout.', 'error');
                }
            } catch (error) {
                console.error('Logout error:', error);
                Swal.fire('Error System!', 'Cek koneksi atau log server.', 'error');
            }
        }
    </script>
</body>

</html>