<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran - SPP Payment</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900">

    <div class="max-w-2xl mx-auto min-h-screen bg-white shadow-2xl flex flex-col relative">
        
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 pt-12 pb-8 rounded-b-3xl mb-6 shadow-md">
            <div class="flex items-center gap-4 mb-4">
                <a href="{{ route('parent.dashboard') }}">
                    <button class="p-2 bg-white/10 rounded-full hover:bg-white/20 transition-colors">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                </a>
                <div>
                    <h1 class="text-white text-2xl font-bold">Detail Pembayaran</h1>
                    <p class="text-indigo-100 text-sm">
                        {{ $paymentMonth }} {{ $paymentYear }}
                    </p>
                </div>
            </div>
        </div>

        @php
            // Asumsi variabel fee dikirim dari controller, jika tidak ada diset default
            $tuitionFee = $tuitionFee ?? 0;
            $administrationFee = $administrationFee ?? 0;
            $libraryFee = $libraryFee ?? 0;
            $facilityFee = $facilityFee ?? 0;
            $totalAmount = $tuitionFee + $administrationFee + $libraryFee + $facilityFee;
        @endphp

        <div class="px-6 space-y-5 flex-1 pb-8">
            <div class="p-4 bg-orange-50 border border-orange-200 rounded-xl">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-orange-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <h4 class="text-orange-900 font-medium mb-1">Jatuh Tempo</h4>
                        <p class="text-orange-700 text-sm">
                            Harap melakukan pembayaran sebelum {{ $dueDate ?? 'tanggal 10' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="p-5 border border-gray-200 rounded-xl bg-gray-50/50">
                <div class="flex items-center gap-4 mb-5">
                    <div class="w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center shadow-inner">
                        <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Nama Siswa</p>
                        <h3 class="text-gray-900 font-bold text-lg">{{ $studentName }}</h3>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center shadow-inner">
                        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Kelas</p>

                        <h3 class="text-gray-900 font-bold text-lg">{{ $studentClass }}</h3>
                    </div>
                </div>
            </div>

            <div class="p-5 border border-gray-200 rounded-xl">
                <h3 class="text-gray-900 font-bold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Rincian Biaya
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-800 font-semibold">Biaya SPP</p>
                            <p class="text-gray-500 text-sm">Uang sekolah bulanan</p>
                        </div>
                        <p class="text-gray-900 font-bold">Rp {{ number_format($tuitionFee, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-2xl shadow-lg relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-white opacity-10 rounded-full blur-xl"></div>
                <div class="flex items-center justify-between relative z-10">
                    <div>
                        <p class="text-indigo-200 text-sm mb-1 font-medium">Total Pembayaran</p>
                        <h2 class="text-white text-3xl font-extrabold tracking-tight">Rp {{ number_format($totalAmount, 0, ',', '.') }}</h2>
                    </div>
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="mb-10">
                <label for="metode_pembayaran" class="block text-gray-700 text-sm font-bold mb-2">Metode Pembayaran</label>
                <select id="metode_pembayaran" name="metode_pembayaran" class="block w-full h-12 px-3 py-8 text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="" disabled selected>Pilih metode pembayaran</option>
                    @foreach ($metodePembayaran as $method)
                    <option value="{{ $method->id }}">{{ $method->nama_metode }} ({{ $method->nama_bank }})</option>
                    @endforeach
                </select>

            </div>
        </div>

        <div class="sticky bottom-0 w-full bg-white/95 backdrop-blur-md border-t border-gray-200 p-6 shadow-[0_-10px_20px_-10px_rgba(0,0,0,0.1)] z-50">
            <form action="{{ route('payment.process') }}" method="POST" id="paymentForm">
                @csrf
                <input type="hidden" name="bulan_dibayar" value="{{ $paymentMonth }}">
                <input type="hidden" name="tahun_dibayar" value="{{ $paymentYear }}">
                <input type="hidden" name="jumlah_bayar" value="{{ $totalAmount }}">

                <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-bold py-4 text-lg rounded-xl shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5">
                    Bayar Sekarang
                </button>
            </form>
            <p class="text-center text-gray-500 text-xs mt-4 flex items-center justify-center gap-1">
                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                Pembayaran aman dan terenkripsi
            </p>
        </div>
    </div>

</body>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById('paymentForm');
        const selectMetode = document.getElementById('metode_pembayaran');

        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Tahan dulu form agar tidak langsung terkirim

            const metodeValue = selectMetode.value;
            
            // 1. Validasi: Cegah user bayar kalau belum pilih bank/metode
            if (!metodeValue) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Metode Belum Dipilih',
                    text: 'Silakan pilih Metode Pembayaran terlebih dahulu sebelum melanjutkan.',
                    confirmButtonColor: '#4f46e5'
                });
                return; // Hentikan proses

            }

            // Ambil teks nama bank yang dipilih untuk ditampilkan di popup
            const metodeText = selectMetode.options[selectMetode.selectedIndex].text;

            // 2. Tampilkan SweetAlert Konfirmasi
            Swal.fire({
                title: 'Konfirmasi Pembayaran',
                html: `Anda akan membayar tagihan SPP sebesar <br><b class="text-2xl text-indigo-600">Rp {{ number_format($totalAmount, 0, ',', '.') }}</b><br><br>Via: <b>${metodeText}</b>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Bayar Sekarang!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // 3. Masukkan id metode pembayaran ke dalam form secara diam-diam
                    let hiddenInput = document.createElement('input');
                    hiddenInput.setAttribute('type', 'hidden');
                    // Ganti 'id_metode_pembayaran' sesuai dengan yang diminta di Controller kamu
                    hiddenInput.setAttribute('name', 'id_metode_pembayaran'); 
                    hiddenInput.setAttribute('value', metodeValue);
                    form.appendChild(hiddenInput);

                    // 4. Munculkan loading agar terlihat profesional
                    Swal.fire({
                        title: 'Memproses Transaksi...',
                        text: 'Mohon tunggu sebentar, jangan tutup halaman ini.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // 5. Kirim data ke server
                    form.submit();
                }
            });
        });
    });
</script>

</html>