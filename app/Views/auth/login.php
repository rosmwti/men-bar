<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/assets/images/LOGO_SUTA.png" type="image/png">
    <title>Login - SUTA Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { poppins: ['Poppins', 'sans-serif'] },
                    colors: {
                        primary: { DEFAULT: '#007979', 50: '#e6f3f3', 100: '#b3dfdf', 200: '#80cccc', 300: '#4db8b8', 400: '#26a5a5', 500: '#007979', 600: '#006161', 700: '#004949', 800: '#003030', 900: '#001818' }
                    }
                }
            }
        }
    </script>
    <style>
        * { font-family: 'Poppins', sans-serif; }
        .login-container { animation: fadeIn 0.6s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        .input-focus { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .input-focus:focus { border-color: #007979; box-shadow: 0 0 0 3px rgba(0,121,121,0.1); }
        .glass { backdrop-filter: blur(10px); background: rgba(255,255,255,0.8); }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-primary-50 via-white to-primary-100 flex items-center justify-center p-4">
    <!-- Background decoration -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-primary/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-primary/5 rounded-full blur-3xl"></div>
    </div>

    <div class="login-container w-full max-w-md relative z-10">
        <div class="text-center mb-8">
            <img src="/assets/images/LOGO_SUTA.png" alt="SUTA" class="w-20 h-20 mx-auto mb-4 rounded-2xl shadow-lg object-contain bg-white p-2">
            <h1 class="text-2xl font-bold text-gray-800">SUTA Inventory</h1>
            <p class="text-gray-500 mt-1 text-sm">Inventory Management System</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
            <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm flex items-center gap-2">
                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <?= session()->getFlashdata('success') ?>
            </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <?= session()->getFlashdata('error') ?>
            </div>
            <?php endif; ?>

            <form action="/login" method="POST">
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Username</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <input type="text" name="username" required
                            class="input-focus w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none"
                            placeholder="Masukkan username">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                        <input type="password" name="password" required
                            class="input-focus w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none"
                            placeholder="Masukkan password">
                    </div>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-primary to-primary-600 text-white py-2.5 rounded-xl font-semibold text-sm hover:shadow-lg hover:shadow-primary/25 transition-all duration-200 active:scale-[0.98]">
                    Masuk
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-gray-100">
                <p class="text-[10px] text-gray-400 text-center mb-2 uppercase tracking-wider font-medium">Akun Demo</p>
                <div class="grid grid-cols-3 gap-2 text-[10px] text-gray-500">
                    <div class="p-2 bg-primary-50 rounded-xl text-center border border-primary-100">
                        <p class="font-semibold text-gray-700">admin</p>
                        <p class="text-gray-500">admin123</p>
                        <p class="text-primary font-medium">Purchase</p>
                    </div>
                    <div class="p-2 bg-blue-50 rounded-xl text-center border border-blue-100">
                        <p class="font-semibold text-gray-700">staff</p>
                        <p class="text-gray-500">staff123</p>
                        <p class="text-blue-500 font-medium">Staff</p>
                    </div>
                    <div class="p-2 bg-yellow-50 rounded-xl text-center border border-yellow-100">
                        <p class="font-semibold text-gray-700">owner</p>
                        <p class="text-gray-500">owner123</p>
                        <p class="text-yellow-600 font-medium">Owner</p>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-center text-[10px] text-gray-400 mt-6">&copy; <?= date('Y') ?> SUTA Inventory. All rights reserved.</p>
    </div>
</body>
</html>
