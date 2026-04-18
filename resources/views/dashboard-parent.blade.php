<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Orang Tua - SPP Online</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <div class="max-w-5xl mx-auto min-h-screen bg-white shadow-2xl relative pb-20">
        
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 lg:px-10 pt-12 pb-16 rounded-b-[2.5rem]">
            <div class="flex items-start justify-between mb-8">
                <div>
                    <p class="text-indigo-100 text-sm mb-1 font-medium">Selamat Datang,</p>
                    <h1 class="text-white text-2xl lg:text-3xl font-bold">Orang Tua Siswa</h1>
                </div>
                
                <button onclick="handleLogout()" class="p-2.5 bg-white/10 rounded-full hover:bg-red-500 hover:text-white text-white transition-all shadow-sm" title="Keluar">
                    <svg class="w-5 h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </button>
            </div>

            <div class="bg-white/95 backdrop-blur p-5 lg:p-6 rounded-2xl shadow-lg border border-white/20 max-w-2xl mx-auto lg:ml-0">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-100 to-indigo-200 rounded-full flex items-center justify-center shadow-inner">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-gray-900 text-lg font-bold">{{ $studentName }}</h3>
                        <p class="text-indigo-600 font-medium text-sm">{{ $studentClass }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 lg:px-10 -mt-6">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                
                <div class="lg:col-span-7 space-y-6">
                    
                    <div class="bg-gradient-to-br from-orange-500 to-orange-600 p-6 lg:p-8 rounded-2xl shadow-lg lg:shadow-orange-200/50 relative overflow-hidden">
                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-white opacity-10 rounded-full blur-2xl"></div>
                        
                        <div class="flex items-start justify-between mb-3 relative z-10">
                            <div>
                                <p class="text-orange-100 text-sm mb-1 font-medium">Tagihan Saat Ini</p>
                                <p class="text-white text-xs opacity-90 font-semibold">{{ $unpaidMonth }}</p>
                            </div>
                            <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center shadow-inner">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="mb-6 relative z-10">
                            <h2 class="text-white text-4xl font-extrabold tracking-tight">
                                Rp {{ number_format($outstandingBalance, 0, ',', '.') }}
                            </h2>
                        </div>
                        
                        <div class="relative z-10">
                            @if($outstandingBalance > 0)
                                <a href="{{ route('payment.detail', ['monthId' => strtolower(str_replace(' ', '-', $unpaidMonth))]) }}" class="block">
                                    <button class="w-full bg-white text-orange-600 hover:bg-orange-50 hover:shadow-lg font-bold py-3.5 px-4 rounded-xl transition-all duration-300 transform hover:-translate-y-0.5">
                                        Bayar Sekarang
                                    </button>
                                </a>
                            @else
                                <button disabled class="w-full bg-white/20 text-white font-bold py-3.5 px-4 rounded-xl cursor-not-allowed border border-white/30">
                                    Semua Tagihan Lunas
                                </button>
                            @endif
                        </div>
                    </div>

                    <div>
                        <h3 class="text-gray-800 font-bold mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            Ringkasan Pembayaran
                        </h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-5 rounded-2xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-green-50 shadow-sm hover:shadow-md transition-shadow">
                                <p class="text-emerald-600 text-sm mb-1 font-medium">Total Terbayar</p>
                                <h4 class="text-emerald-700 text-xl lg:text-2xl font-extrabold">Rp {{ number_format($totalTerbayar, 0, ',', '.') }}</h4>
                                <p class="text-emerald-600/80 text-xs mt-1 font-medium">{{ $jumlahBulanTerbayar }} bulan lunas</p>
                            </div>
                            </div>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-6 mt-2 lg:mt-0">
                    <div>
                        <h3 class="text-gray-800 font-bold mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                            Menu Cepat
                        </h3>
                        
                        <div class="space-y-3">
                            <a href="{{ route('parent.history') }}" class="block group">
                                <div class="p-4 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-indigo-200 transition-all duration-200">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-indigo-50 group-hover:bg-indigo-100 rounded-xl flex items-center justify-center transition-colors">
                                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </div>
                                            <div>
                                                <h4 class="text-gray-900 font-bold">Riwayat Pembayaran</h4>
                                                <p class="text-gray-500 text-sm">Lihat semua transaksi</p>
                                            </div>
                                        </div>
                                        <svg class="w-5 h-5 text-gray-300 group-hover:text-indigo-500 transform group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        async function handleLogout() {
            Swal.fire({
                title: 'Keluar dari Portal?',
                text: "Anda akan diminta login kembali untuk melihat tagihan.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); }});
                        
                        const response = await fetch('/orang-tua/logout', {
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
                        Swal.fire('Error System!', 'Tidak dapat terhubung ke server.', 'error');
                    }
                }
            });
        }
    </script>
</body>
</html>