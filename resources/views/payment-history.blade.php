<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pembayaran - SPP Payment</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900">

    <div class="max-w-2xl mx-auto min-h-screen bg-white shadow-2xl relative pb-6 flex flex-col">
      
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 pt-12 pb-8 rounded-b-3xl mb-6 shadow-md">
            <div class="flex items-center gap-4 mb-4">
                <a href="{{ route('parent.dashboard') }}" class="p-2 bg-white/10 rounded-full hover:bg-white/20 transition-colors inline-block">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h1 class="text-white text-2xl font-bold">Riwayat Pembayaran</h1>
            </div>
            <p class="text-indigo-100 text-sm">Semua transaksi SPP Anda tercatat di sini.</p>
        </div>

        <div class="px-6 space-y-4 flex-1">
            @forelse ($payments as $index => $payment)
                <div class="p-5 border border-gray-200 rounded-xl hover:shadow-lg transition-all hover:border-indigo-200 bg-white" style="animation: fadeIn 0.3s ease-out {{ $index * 0.08 }}s both;">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-start gap-4 flex-1">
                            <div class="w-14 h-14 bg-gradient-to-br from-green-100 to-emerald-100 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-inner">
                                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div class="flex-1 mt-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <h3 class="text-gray-900 font-bold text-lg">
                                        SPP {{ $payment->bulan_dibayar }} {{ $payment->tahun_dibayar }}
                                    </h3>
                                    <span class="bg-green-100 text-green-700 px-2 py-0.5 text-[10px] uppercase font-bold rounded-md">
                                        Lunas
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 text-gray-500 text-sm mb-3 font-medium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span>{{ \Carbon\Carbon::parse($payment->tgl_bayar)->translatedFormat('d F Y') }}</span>
                                </div>
                                <p class="text-indigo-600 font-extrabold text-xl">
                                    Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-dashed border-gray-200 space-y-2">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500 font-medium">Metode Bayar</span>
                            <span class="text-gray-900 font-semibold">
                                {{ $payment->metodePembayaran->nama_bank ?? '-' }} ({{ $payment->metodePembayaran->nama_metode ?? '-' }})
                            </span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-gray-500 font-medium">Diterima Oleh</span>
                            <span class="bg-gray-100 text-gray-800 px-2.5 py-1 rounded-md font-semibold text-xs">
                                {{ $payment->petugas->name ?? 'Sistem (Online)' }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-16 px-6 text-center text-gray-500 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm border border-gray-100">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-1">Belum Ada Transaksi</h3>
                    <p class="text-sm">Riwayat pembayaran SPP akan muncul di sini.</p>
                </div>
            @endforelse
        </div>

        @if ($payments->count() > 0)
            <div class="px-6 mt-8">
                <div class="p-6 bg-gradient-to-br from-indigo-50 to-blue-50 border border-indigo-100 shadow-sm rounded-2xl">
                    <div class="flex items-center justify-between mb-3 border-b border-indigo-100/50 pb-3">
                        <p class="text-gray-600 font-medium">Total Bulan Lunas</p>
                        <p class="text-indigo-900 text-lg font-bold">
                            {{ $payments->count() }} Bulan
                        </p>
                    </div>
                    <div class="flex items-center justify-between mt-1">
                        <p class="text-gray-600 font-medium">Total Nominal Terbayar</p>
                        <p class="text-indigo-700 text-2xl font-extrabold">
                            Rp {{ number_format($payments->sum('jumlah_bayar'), 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <style>
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(15px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </div>
</body>
</html>