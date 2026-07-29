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
        
        <!-- TAMBAHAN: Header User Info & Logout -->
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-100">
            <span class="text-sm text-gray-600">
                Halo, <strong class="text-blue-600">{{ auth()->user()->name ?? 'Admin' }}</strong>
            </span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-semibold hover:underline">
                    Keluar (Logout)
                </button>
            </form>
        </div>

        <h1 class="text-3xl font-bold text-center text-blue-600 mb-2">Web Analyzer</h1>
        <p class="text-center text-gray-500 mb-6">Masukkan URL website untuk menganalisis Performa & Keamanan</p>

        <!-- Form Input -->
        <form id="analyzeForm" action="{{ route('scan.analyze') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <input type="url" name="url" placeholder="https://contoh.com" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm">
                @error('url')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Tombol Submit dengan Spinner -->
            <button type="submit" id="submitBtn" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg shadow transition duration-200 flex items-center justify-center space-x-2">
                <span id="btnIcon">🔍</span>
                
                <svg id="btnSpinner" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>

                <span id="btnText">Analisis Sekarang</span>
            </button>
        </form>

        <!-- Riwayat Scan Terakhir -->
        <div class="mt-8">
            <h2 class="text-lg font-semibold mb-3 border-b pb-2">Riwayat Analisis Terakhir</h2>
            <ul class="divide-y divide-gray-200">
                @forelse($scans as $scan)
                    @php
                        $badgeColors = [
                            'A' => 'bg-emerald-100 text-emerald-800 border border-emerald-300',
                            'B' => 'bg-blue-100 text-blue-800 border border-blue-300',
                            'C' => 'bg-amber-100 text-amber-800 border border-amber-300',
                            'D' => 'bg-orange-100 text-orange-800 border border-orange-300',
                            'E' => 'bg-red-100 text-red-800 border border-red-300',
                            'F' => 'bg-red-200 text-red-900 border border-red-400',
                        ];
                        $badgeColor = $badgeColors[$scan->gtmetrix_grade] ?? 'bg-gray-200 text-gray-800';
                    @endphp
                    <li class="py-3 flex justify-between items-center hover:bg-gray-50 px-2 rounded transition">
                        <div>
                            <p class="font-medium text-gray-800">{{ $scan->domain_name }}</p>
                            <p class="text-xs text-gray-400">{{ $scan->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span class="px-2.5 py-1 text-xs font-extrabold rounded {{ $badgeColor }}">
                                Grade: {{ $scan->gtmetrix_grade ?? '-' }}
                            </span>
                            <a href="{{ route('scan.show', $scan->id) }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm flex items-center gap-1">
                                <span>Detail</span> &rarr;
                            </a>
                        </div>
                    </li>
                @empty
                    <li class="py-6 text-center">
                        <p class="text-sm text-gray-400">Belum ada analisis yang dilakukan.</p>
                    </li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- Script Kontrol Spinner & Anti-Double Click -->
    <script>
        document.getElementById('analyzeForm').addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            const icon = document.getElementById('btnIcon');
            const spinner = document.getElementById('btnSpinner');
            const text = document.getElementById('btnText');

            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            btn.classList.remove('hover:bg-blue-700');

            icon.classList.add('hidden');
            spinner.classList.remove('hidden');

            text.innerText = 'Sedang Menganalisis...';
        });
    </script>

</body>
</html>