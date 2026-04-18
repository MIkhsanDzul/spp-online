<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sistem SPP</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="font-sans antialiased text-gray-900 min-h-screen flex">

    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-indigo-800 to-indigo-900 text-white items-center justify-center p-12 relative overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-white opacity-5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-indigo-500 opacity-20 rounded-full blur-3xl"></div>
        
        <div class="relative z-10 max-w-lg">
            <div class="w-16 h-16 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-8 border border-white/20">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </div>
            <h1 class="text-4xl font-extrabold mb-4 leading-tight">Portal Manajemen<br>SPP Terpadu</h1>
            <p class="text-indigo-200 text-lg">Kelola data siswa, tarif pembayaran, dan transaksi keuangan sekolah dalam satu dasbor yang aman dan efisien.</p>
        </div>
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center bg-gray-50 p-8">
        <div class="max-w-md w-full bg-white p-10 rounded-3xl shadow-xl lg:shadow-none lg:bg-transparent lg:p-0">
            
            <div class="text-center lg:text-left mb-10">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang</h2>
                <p class="text-gray-500">Silakan masuk menggunakan akun petugas Anda.</p>
            </div>
            
            <form id="loginForm" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat Email</label>
                    <input type="email" id="email" required placeholder="admin@sekolah.com" 
                        class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <input type="password" id="password" required placeholder="••••••••" 
                        class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-white transition-colors">
                </div>

                <button type="submit" class="w-full flex justify-center py-3.5 px-4 rounded-xl shadow-lg shadow-indigo-200 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
                    Masuk ke Sistem
                </button>
            </form>
            
            <div class="mt-8 text-center text-sm text-gray-500">
                <p>Khusus Administrator & Petugas TU</p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').onsubmit = async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const btn = e.target.querySelector('button[type="submit"]');

            // Efek loading pada tombol
            const originalText = btn.innerHTML;
            btn.innerHTML = 'Memproses...';
            btn.disabled = true;

            try {
                const res = await fetch('/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ email, password })
                });

                const data = await res.json();
                
                if (res.ok) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: data.message, showConfirmButton: false, timer: 1500 })
                    .then(() => window.location.href = '/dashboard');
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: data.error || 'Terjadi kesalahan' });
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            } catch (error) {
                Swal.fire({ icon: 'error', title: 'Error Server', text: 'Tidak dapat terhubung ke server.' });
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        };
    </script>
</body>
</html>