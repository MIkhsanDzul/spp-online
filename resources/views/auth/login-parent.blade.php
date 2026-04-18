<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Orang Tua - SPP Online</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="font-sans antialiased bg-gradient-to-br from-blue-50 via-indigo-50 to-white min-h-screen flex items-center justify-center p-4">

    <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-indigo-200 opacity-40 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 -left-10 w-72 h-72 bg-blue-200 opacity-40 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-md w-full bg-white rounded-[2rem] shadow-2xl border border-white/50 overflow-hidden relative">

        <div class="bg-gradient-to-r from-indigo-600 to-blue-600 p-8 text-center">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-white mb-1">Portal Orang Tua</h2>
            <p class="text-indigo-100 text-sm">Cek tagihan & riwayat SPP putra/putri Anda</p>
        </div>

        <div class="p-8">
            <form id="loginParentForm" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">NISN (Nomor Induk Siswa Nasional)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                            </svg>
                        </div>
                        <input type="text" id="nisn" required maxlength="10" placeholder="Masukkan 10 digit NISN"
                            class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">NIS (Nomor Induk Siswa)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input type="password" id="nis" required maxlength="8" placeholder="Masukkan NIS siswa"
                            class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                    </div>
                    <p class="text-xs text-gray-500 mt-2 ml-1">Gunakan NIS siswa sebagai kata sandi.</p>
                </div>

                <button type="submit" class="w-full flex justify-center py-3.5 px-4 rounded-xl shadow-lg shadow-indigo-200 text-base font-bold text-white bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all mt-6">
                    Lihat Tagihan
                </button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('loginParentForm').onsubmit = async (e) => {
            e.preventDefault();
            const nisn = document.getElementById('nisn').value;
            const nis = document.getElementById('nis').value;
            const btn = e.target.querySelector('button[type="submit"]');

            // Efek loading
            const originalText = btn.innerHTML;
            btn.innerHTML = 'Memverifikasi...';
            btn.disabled = true;

            try {
                const res = await fetch('/orang-tua/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json', // TAMBAHKAN BARIS INI
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        nisn,
                        nis
                    })
                });

                const data = await res.json();

                if (res.ok) {
                    Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: data.message,
                            showConfirmButton: false,
                            timer: 1500
                        })
                        .then(() => window.location.href = data.redirect || '/orang-tua/dashboard');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: data.error || 'Data tidak ditemukan'
                    });
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error Server',
                    text: 'Tidak dapat terhubung ke server.'
                });
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        };
    </script>
</body>

</html>