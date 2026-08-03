<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Website Analyzer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-xl shadow-lg p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-blue-600">Admin Login</h1>
            <p class="text-sm text-gray-500 mt-1">Masuk untuk mengakses Web Analyzer</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-sm p-3 rounded-lg mb-4">
                {{ $errors->first('email') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Admin</label>
                <!-- Tambahan id="email" dan autocomplete -->
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="admin@example.com">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <!-- Tambahan id="password" dan autocomplete -->
                <input type="password" name="password" id="password" required autocomplete="current-password"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="••••••••">
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label for="remember" class="ml-2 block text-sm text-gray-700">Ingat Saya</label>
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg shadow transition duration-200">
                Masuk ke System
            </button>
        </form>

        <!-- Tambahan Bagian Demo Publik -->
        <div class="mt-8 border-t border-gray-200 pt-6">
            <div class="text-center mb-4">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Akses Demo Publik</span>
            </div>
            
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 flex justify-between items-center">
                <span class="text-sm text-gray-600">
                    <span class="font-bold text-gray-800">Email:</span> admin@example.com
                </span>
                <button type="button" onclick="isiOtomatis()" 
                        class="bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold py-1.5 px-4 rounded-md transition-colors shadow-sm">
                    Isi Otomatis
                </button>
            </div>
        </div>

    </div>

    <!-- Script JavaScript untuk Tombol Isi Otomatis -->
    <script>
        function isiOtomatis() {
            // Mengambil input berdasarkan ID dan mengisi valuenya
            document.getElementById('email').value = 'admin@gmail.com';
            
            // Masukkan password aslimu di sini. Tenang, di layar tetap jadi titik-titik
            document.getElementById('password').value = 'admin123'; 
        }
    </script>

</body>
</html>