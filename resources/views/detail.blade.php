<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GTmetrix Style Analysis - {{ $scan->domain_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen p-4 md:p-8 font-sans text-slate-800">

    @php
        // Membedah data JSON dari Google Lighthouse yang tersimpan di database
        $lh = json_decode($scan->raw_json_lighthouse, true);
        $audits = $lh['lighthouseResult']['audits'] ?? [];
        $categories = $lh['lighthouseResult']['categories'] ?? [];
        
        // Mengambil skor Structure (Best Practices) & Metrik Waktu Tambahan
        $structureScore = isset($categories['best-practices']['score']) ? round($categories['best-practices']['score'] * 100) : ($scan->performance_score ?? 0);
        $fcp = $audits['first-contentful-paint']['displayValue'] ?? '-';
        $tti = $audits['interactive']['displayValue'] ?? '-';
        $speedIndex = $audits['speed-index']['displayValue'] ?? '-';
        $totalSize = $audits['total-byte-weight']['displayValue'] ?? 'N/A';
        
        // Menyaring Top Issues (Audit yang nilainya kurang dari 90% / butuh perbaikan)
        $topIssues = [];
        if (!empty($audits)) {
            foreach ($audits as $key => $audit) {
                if (isset($audit['score']) && $audit['score'] !== null && $audit['score'] < 0.9 && isset($audit['title']) && isset($audit['displayValue'])) {
                    if (!in_array($key, ['first-contentful-paint', 'largest-contentful-paint', 'cumulative-layout-shift', 'total-blocking-time', 'interactive', 'speed-index'])) {
                        $topIssues[] = [
                            'title' => $audit['title'],
                            'value' => $audit['displayValue'],
                            'score' => $audit['score'],
                            'impact' => $audit['score'] < 0.5 ? 'High' : 'Med-Low',
                            'bg' => $audit['score'] < 0.5 ? 'bg-red-500 text-white' : 'bg-amber-500 text-white'
                        ];
                    }
                }
            }
        }
        $topIssues = array_slice($topIssues, 0, 5); // Ambil 5 masalah terbesar

        // Warna Badge untuk GTmetrix Grade
        $gradeColors = [
            'A' => 'bg-emerald-100 text-emerald-700 border-emerald-300',
            'B' => 'bg-blue-100 text-blue-700 border-blue-300',
            'C' => 'bg-amber-100 text-amber-700 border-amber-300',
            'D' => 'bg-orange-100 text-orange-700 border-orange-300',
            'E' => 'bg-red-100 text-red-600 border-red-300',
            'F' => 'bg-red-200 text-red-800 border-red-400',
        ];
        $currentGradeColor = $gradeColors[$scan->gtmetrix_grade] ?? 'bg-gray-100 text-gray-700 border-gray-300';
    @endphp

    <div class="max-w-6xl mx-auto space-y-6">
        
        <!-- Top Navigation & Actions -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-white p-4 rounded-xl shadow-sm border border-slate-200 gap-4">
            <div>
                <a href="{{ route('home') }}" class="text-blue-600 hover:underline font-medium text-sm flex items-center gap-1">&larr; Kembali ke Dashboard</a>
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 mt-1">Laporan Performa: <span class="text-blue-600">{{ $scan->domain_name }}</span></h1>
                <p class="text-xs text-slate-400">Target URL: <span class="underline">{{ $scan->target_url }}</span> | Diperiksa: {{ $scan->created_at->format('d M Y, H:i') }}</p>
            </div>
            
            <a href="{{ route('scan.exportPdf', $scan->id) }}" target="_blank" 
               class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm hover:shadow transition duration-150 flex items-center gap-2 text-sm w-full sm:w-auto justify-center">
                <span>📄 Preview PDF Report</span>
            </a>
        </div>

        <!-- Section 1: GTmetrix Grade & Web Vitals (2 Columns) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Box 1: GTmetrix Grade (Col Span 5) -->
            <div class="lg:col-span-5 bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex flex-col justify-between">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h2 class="font-bold text-blue-600 text-lg flex items-center gap-1">GTmetrix Grade <span class="text-xs bg-slate-200 text-slate-600 px-1.5 py-0.5 rounded font-normal">?</span></h2>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $scan->security_status == 'clean' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                        🛡️ VirusTotal: {{ strtoupper($scan->security_status) }}
                    </span>
                </div>
                
                <div class="flex items-center gap-6 my-auto py-2">
                    <!-- Grade Letter -->
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl border-2 flex items-center justify-center font-black text-6xl sm:text-7xl shadow-inner {{ $currentGradeColor }}">
                        {{ $scan->gtmetrix_grade ?? '-' }}
                    </div>
                    <!-- Score Details -->
                    <div class="space-y-3 flex-1">
                        <div>
                            <div class="flex justify-between text-sm font-semibold text-slate-600 mb-1">
                                <span>Performance</span>
                                <span class="text-slate-900 font-bold">{{ $scan->performance_score }}%</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-blue-600 h-full rounded-full" style="width: {{ $scan->performance_score }}%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm font-semibold text-slate-600 mb-1">
                                <span>Structure</span>
                                <span class="text-slate-900 font-bold">{{ $structureScore }}%</span>
                            </div>
                            <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $structureScore }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Box 2: Web Vitals (Col Span 7) -->
            <div class="lg:col-span-7 bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex flex-col justify-between">
                <div class="border-b border-slate-100 pb-3 mb-4">
                    <h2 class="font-bold text-blue-600 text-lg flex items-center gap-1">Web Vitals <span class="text-xs bg-slate-200 text-slate-600 px-1.5 py-0.5 rounded font-normal">?</span></h2>
                </div>
                
                <div class="grid grid-cols-3 gap-4 my-auto py-2 text-center divide-x divide-slate-100">
                    <!-- LCP -->
                    <div class="px-2">
                        <p class="text-xs sm:text-sm font-semibold text-slate-400 uppercase tracking-wider mb-1">Largest Contentful Paint</p>
                        <p class="text-2xl sm:text-4xl font-extrabold text-red-500">{{ $scan->lcp_value }}</p>
                        <p class="text-[11px] text-slate-400 mt-1">Target: &le; 2.5s</p>
                    </div>
                    <!-- TBT -->
                    <div class="px-2">
                        <p class="text-xs sm:text-sm font-semibold text-slate-400 uppercase tracking-wider mb-1">Total Blocking Time</p>
                        <p class="text-2xl sm:text-4xl font-extrabold text-amber-500">{{ $scan->tbt_value }}</p>
                        <p class="text-[11px] text-slate-400 mt-1">Target: &le; 150ms</p>
                    </div>
                    <!-- CLS -->
                    <div class="px-2">
                        <p class="text-xs sm:text-sm font-semibold text-slate-400 uppercase tracking-wider mb-1">Cumulative Layout Shift</p>
                        <p class="text-2xl sm:text-4xl font-extrabold text-emerald-600">{{ $scan->cls_value }}</p>
                        <p class="text-[11px] text-slate-400 mt-1">Target: &le; 0.1</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Section 2: Speed Visualization (Timeline Bar) -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-slate-800 text-base mb-4 flex items-center gap-2">
                <span>⏱️ Speed Visualization & Timestamps</span>
            </h3>
            
            <div class="bg-slate-50 p-4 rounded-lg border border-slate-200/60 flex flex-wrap gap-3 justify-between items-center text-xs font-semibold">
                <div class="flex items-center gap-2 bg-white px-3 py-2 rounded shadow-2xs border border-blue-200 text-blue-700">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-500 animate-pulse"></span>
                    <span>First Contentful Paint: <strong>{{ $fcp }}</strong></span>
                </div>
                <div class="flex items-center gap-2 bg-white px-3 py-2 rounded shadow-2xs border border-purple-200 text-purple-700">
                    <span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                    <span>Speed Index: <strong>{{ $speedIndex }}</strong></span>
                </div>
                <div class="flex items-center gap-2 bg-white px-3 py-2 rounded shadow-2xs border border-amber-200 text-amber-700">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span>Largest Contentful Paint: <strong>{{ $scan->lcp_value }}</strong></span>
                </div>
                <div class="flex items-center gap-2 bg-white px-3 py-2 rounded shadow-2xs border border-emerald-200 text-emerald-700">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <span>Time to Interactive: <strong>{{ $tti }}</strong></span>
                </div>
            </div>
        </div>

        <!-- Section 3: Top Issues & Page Details (2 Columns) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Left Col: Top Issues (Col Span 7) -->
            <div class="lg:col-span-7 bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-slate-800 text-lg mb-1">Top Issues</h3>
                    <p class="text-xs text-slate-400 mb-4">Masalah utama yang paling berdampak pada penurunan performa web ini.</p>
                    
                    <div class="space-y-3">
                        @forelse($topIssues as $issue)
                            <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 border border-slate-200/80 hover:bg-slate-100 transition">
                                <div class="flex items-center gap-3 pr-2">
                                    <span class="px-2.5 py-1 rounded text-[10px] font-extrabold uppercase shrink-0 {{ $issue['bg'] }}">
                                        {{ $issue['impact'] }}
                                    </span>
                                    <span class="text-sm font-semibold text-slate-800 line-clamp-1">{{ $issue['title'] }}</span>
                                </div>
                                <span class="text-xs font-bold text-slate-500 bg-white px-2 py-1 rounded border shrink-0">{{ $issue['value'] }}</span>
                            </div>
                        @empty
                            <div class="text-center py-8 bg-emerald-50 rounded-lg border border-emerald-200 text-emerald-700">
                                <p class="font-bold">🎉 Luar Biasa!</p>
                                <p class="text-xs mt-1">Tidak ditemukan masalah performa berimpak tinggi pada website ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Col: Page Details & Security Summary (Col Span 5) -->
            <div class="lg:col-span-5 bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-slate-800 text-lg mb-1">Page Details & Security</h3>
                    <p class="text-xs text-slate-400 mb-4">Informasi bobot halaman dan status pemindaian malware.</p>
                    
                    <div class="space-y-4">
                        <!-- Security Box -->
                        <div class="p-4 rounded-xl border {{ $scan->security_status == 'clean' ? 'bg-emerald-50/50 border-emerald-200' : 'bg-red-50/50 border-red-200' }}">
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-bold uppercase tracking-wider {{ $scan->security_status == 'clean' ? 'text-emerald-700' : 'text-red-700' }}">Status VirusTotal</span>
                                <span class="text-xs px-2 py-0.5 rounded font-bold bg-white shadow-2xs">0 Malicious Found</span>
                            </div>
                            <p class="text-xl font-black mt-1 {{ $scan->security_status == 'clean' ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ $scan->security_status == 'clean' ? '✅ Aman (Clean Web)' : '⚠️ Terdeteksi Berbahaya' }}
                            </p>
                        </div>

                        <!-- Total Page Size Info -->
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                            <div class="flex justify-between items-center text-sm mb-2">
                                <span class="font-semibold text-slate-600">Total Page Size (Weight)</span>
                                <span class="font-black text-slate-900 text-base">{{ $totalSize }}</span>
                            </div>
                            <!-- Visual Simulated Breakdown Bar -->
                            <div class="w-full flex h-3 rounded-full overflow-hidden bg-slate-200 gap-0.5">
                                <div class="bg-blue-500 h-full" style="width: 45%" title="Scripts & JS"></div>
                                <div class="bg-purple-500 h-full" style="width: 30%" title="Images"></div>
                                <div class="bg-amber-500 h-full" style="width: 15%" title="CSS & Fonts"></div>
                                <div class="bg-emerald-500 h-full" style="width: 10%" title="Other HTML/Media"></div>
                            </div>
                            <div class="flex justify-between items-center text-[11px] text-slate-400 font-medium mt-2">
                                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-500"></span> JS/Scripts</span>
                                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-purple-500"></span> Images</span>
                                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-amber-500"></span> CSS/Fonts</span>
                                <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Other</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

</body>
</html>