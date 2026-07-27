<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Analyzer & Security Scanner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center p-6">

    <div class="max-w-2xl w-full bg-white rounded-xl shadow-lg p-8">
        <h1 class="text-3xl font-bold text-center text-blue-600 mb-2">Web Analyzer</h1>
        <p class="text-center text-gray-500 mb-6">Masukkan URL website untuk menganalisis Performa & Keamanan</p>

        <!-- Form Input -->
        <form action="{{ route('scan.analyze') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <input type="url" name="url" placeholder="https://contoh.com" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('url')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-200">
                🔍 Analisis Sekarang
            </button>
        </form>

        <!-- Riwayat Scan Terakhir -->
        <div class="mt-8">
            <h2 class="text-lg font-semibold mb-3 border-b pb-2">Riwayat Analisis Terakhir</h2>
            <ul class="divide-y divide-gray-200">
                @forelse($scans as $scan)
                    <li class="py-3 flex justify-between items-center">
                        <div>
                            <p class="font-medium text-gray-800">{{ $scan->domain_name }}</p>
                            <p class="text-xs text-gray-400">{{ $scan->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2.5 py-1 text-xs font-bold rounded bg-gray-200">Grade: {{ $scan->gtmetrix_grade ?? '-' }}</span>
                            <a href="{{ route('scan.show', $scan->id) }}" class="text-blue-600 hover:underline text-sm">Lihat Detail &rarr;</a>
                        </div>
                    </li>
                @empty
                    <p class="text-sm text-gray-400 text-center py-4">Belum ada analisis yang dilakukan.</p>
                @endforelse
            </ul>
        </div>
    </div>

</body>
</html>