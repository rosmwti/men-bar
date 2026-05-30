<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 Internal Server Error - Management Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#007979', 50: '#e6f3f3', 100: '#b3dfdf', 200: '#80cccc', 300: '#4db8b8', 400: '#26a5a5', 500: '#007979', 600: '#006161', 700: '#004949', 800: '#003030', 900: '#001818' }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; }
        .error-container { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        .error-code { font-size: 8rem; font-weight: 800; line-height: 1; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="error-container text-center px-6">
        <div class="error-code text-red-600">500</div>
        <h1 class="text-3xl font-bold text-gray-800 mt-4">Internal Server Error</h1>
        <p class="text-gray-600 mt-2 text-lg">Terjadi kesalahan pada server.</p>
        <p class="text-gray-500 mt-1">Silakan coba beberapa saat lagi atau hubungi administrator.</p>
        <a href="/dashboard" class="inline-block mt-6 px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary-700 transition-colors duration-200 font-medium">
            Kembali ke Dashboard
        </a>
    </div>
</body>
</html>
