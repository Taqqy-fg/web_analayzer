<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Analisis - {{ $scan->domain_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow">
        
        <!-- Header Actions -->
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('home') }}" class="text-blue-500 hover:underline">&larr; Kembali ke Home</a>
            
            <!-- Cukup 1 Tombol Export ke PDF yang membuka Preview (target="_blank") -->
            <a href="{{ route('scan.exportPdf', $scan->id) }}" 
               target="_blank" 
               class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg flex items-center space-x-2 shadow transition duration-200">
                <span>📄 Export ke PDF</span>
            </a>
        </div>

        <h1 class="text-2xl font-bold">Hasil Analisis: {{ $scan->domain_name }}</h1>
        <p class="text-gray-500 mb-6">Target URL: {{ $scan->target_url }}</p>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <h3 class="font-semibold text-blue-800">GTmetrix Grade</h3>
                <p class="text-4xl font-bold text-blue-600 mt-2">{{ $scan->gtmetrix_grade }}</p>
                <p class="text-sm text-gray-600">Score: {{ $scan->performance_score }}%</p>
            </div>
            <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                <h3 class="font-semibold text-green-800">Status Keamanan (VirusTotal)</h3>
                <p class="text-2xl font-bold text-green-600 mt-2 uppercase">{{ $scan->security_status }}</p>
                <p class="text-sm text-gray-600">Malicious Detections: {{ $scan->malicious_count }}</p>
            </div>
        </div>

        <h3 class="font-bold text-lg mb-2">Web Vitals Metrics</h3>
        <div class="grid grid-cols-3 gap-4">
            <div class="p-3 border rounded text-center">
                <p class="text-gray-500 text-sm">LCP</p>
                <p class="font-bold text-xl">{{ $scan->lcp_value }}</p>
            </div>
            <div class="p-3 border rounded text-center">
                <p class="text-gray-500 text-sm">TBT</p>
                <p class="font-bold text-xl">{{ $scan->tbt_value }}</p>
            </div>
            <div class="p-3 border rounded text-center">
                <p class="text-gray-500 text-sm">CLS</p>
                <p class="font-bold text-xl">{{ $scan->cls_value }}</p>
            </div>
        </div>
    </div>
</body>
</html>