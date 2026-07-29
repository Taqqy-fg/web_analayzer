<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Performa - {{ $scan->domain_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen py-8 px-4">

    @php
        $lh = json_decode($scan->raw_json_lighthouse, true);
        $audits = $lh['lighthouseResult']['audits'] ?? [];
        $categories = $lh['lighthouseResult']['categories'] ?? [];
        
        $structureScore = isset($categories['best-practices']['score']) ? round($categories['best-practices']['score'] * 100) : ($scan->performance_score ?? 0);
        $fcp = $audits['first-contentful-paint']['displayValue'] ?? '-';
        $speedIndex = $audits['speed-index']['displayValue'] ?? '-';
        $totalSize = $audits['total-byte-weight']['displayValue'] ?? 'N/A';
        
        $topIssues = [];
        if (!empty($audits)) {
            foreach ($audits as $key => $audit) {
                if (isset($audit['score']) && $audit['score'] !== null && $audit['score'] < 0.9 && isset($audit['title']) && isset($audit['displayValue'])) {
                    if (!in_array($key, ['first-contentful-paint', 'largest-contentful-paint', 'cumulative-layout-shift', 'total-blocking-time', 'interactive', 'speed-index'])) {
                        $topIssues[] = [
                            'title' => $audit['title'],
                            'value' => $audit['displayValue'],
                            'score' => $audit['score'],
                            'impact' => $audit['score'] < 0.5 ? 'HIGH' : 'MED-LOW',
                            'badge_class' => $audit['score'] < 0.5 ? 'bg-red-500 text-white' : 'bg-amber-500 text-white'
                        ];
                    }
                }
            }
        }
        $topIssues = array_slice($topIssues, 0, 5);
        
        $gradeColor = match($scan->gtmetrix_grade) {
            'A' => 'text-emerald-600 bg-emerald-50 border-emerald-300',
            'B' => 'text-blue-600 bg-blue-50 border-blue-300',
            'C' => 'text-amber-600 bg-amber-50 border-amber-300',
            'D' => 'text-orange-600 bg-orange-50 border-orange-300',
            default => 'text-red-600 bg-red-50 border-red-300',
        };
    @endphp

    <div class="max-w-5xl mx-auto space-y-6">
        
        <!-- Top Navigation & Actions -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-white p-4 rounded-xl shadow-sm border border-slate-200 gap-4">
            <div>
                <a href="{{ route('home') }}" class="text-blue-600 hover:underline font-medium text-sm flex items-center gap-1">&larr; Kembali ke Dashboard</a>
                <h1 class="text-xl md:text-2xl font-bold text-slate-900 mt-1">Laporan Performa: <span class="text-blue-600">{{ $scan->domain_name }}</span></h1>
                <p class="text-xs text-slate-400">Target URL: <span class="underline">{{ $scan->target_url }}</span> | Diperiksa: {{ $scan->created_at->format('d M Y, H:i') }}</p>
            </div>
            
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <!-- Tombol Logout -->
                <form action="{{ route('logout') }}" method="POST" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit" class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold px-3.5 py-2.5 rounded-lg shadow-sm transition duration-150 text-sm w-full sm:w-auto flex items-center justify-center">
                        Logout
                    </button>
                </form>

                <!-- Tombol Export Word (.doc) -->
                <a href="{{ route('scan.exportWord', $scan->id) }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm hover:shadow transition duration-150 flex items-center justify-center gap-2 text-sm w-full sm:w-auto">
                    <span>📝 Export Word (.doc)</span>
                </a>

                <!-- Tombol Preview PDF -->
                <a href="{{ route('scan.exportPdf', $scan->id) }}" target="_blank" 
                   class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2.5 rounded-lg shadow-sm hover:shadow transition duration-150 flex items-center justify-center gap-2 text-sm w-full sm:w-auto">
                    <span>📄 Preview PDF Report</span>
                </a>
            </div>
        </div>

        <!-- Section 1: Ringkasan Nilai & Status Keamanan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- GTmetrix Style Card -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex flex-col justify-between">
                <div>
                    <h2 class="text-xs font-bold tracking-wider text-slate-400 uppercase">GTmetrix Grade</h2>
                    <div class="mt-4 flex items-center gap-6">
                        <div class="text-5xl font-extrabold px-6 py-4 rounded-xl border {{ $gradeColor }} flex items-center justify-center shadow-inner">
                            {{ $scan->gtmetrix_grade ?? '-' }}
                        </div>
                        <div class="space-y-1">
                            <div class="text-sm font-medium text-slate-600">Performance Score: <span class="font-bold text-slate-900">{{ $scan->performance_score }}%</span></div>
                            <div class="text-sm font-medium text-slate-600">Structure Score: <span class="font-bold text-slate-900">{{ $structureScore }}%</span></div>
                            <div class="text-xs text-slate-400 pt-1">Total Page Size: {{ $totalSize }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- VirusTotal Security Card -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex flex-col justify-between">
                <div>
                    <h2 class="text-xs font-bold tracking-wider text-slate-400 uppercase">Status Keamanan (VirusTotal)</h2>
                    <div class="mt-4 flex items-center gap-4">
                        @if($scan->security_status == 'clean')
                            <div class="p-3 bg-emerald-100 text-emerald-600 rounded-full">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <div class="text-lg font-bold text-emerald-600">[ AMAN / CLEAN ]</div>
                                <p class="text-xs text-slate-500">Tidak ada ancaman malware atau phising yang terdeteksi.</p>
                            </div>
                        @else
                            <div class="p-3 bg-red-100 text-red-600 rounded-full">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <div>
                                <div class="text-lg font-bold text-red-600">[ BERBAHAYA ]</div>
                                <p class="text-xs text-slate-500">Terdeteksi <span class="font-bold text-red-600">{{ $scan->malicious_count ?? 0 }} vendor</span> mencurigai URL ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Metrik Web Vitals -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 border-b pb-2">Metrik Web Vitals & Kecepatan</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200 text-center">
                    <div class="text-xs font-semibold text-slate-500 uppercase">Largest Contentful Paint (LCP)</div>
                    <div class="text-2xl font-bold text-red-500 mt-1">{{ $scan->lcp_value }}</div>
                    <div class="text-[11px] text-slate-400 mt-1">Rekomendasi: &le; 2.5 s</div>
                </div>

                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200 text-center">
                    <div class="text-xs font-semibold text-slate-500 uppercase">Total Blocking Time (TBT)</div>
                    <div class="text-2xl font-bold text-amber-500 mt-1">{{ $scan->tbt_value }}</div>
                    <div class="text-[11px] text-slate-400 mt-1">Rekomendasi: &le; 200 ms</div>
                </div>

                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200 text-center">
                    <div class="text-xs font-semibold text-slate-500 uppercase">Cumulative Layout Shift (CLS)</div>
                    <div class="text-2xl font-bold text-emerald-500 mt-1">{{ $scan->cls_value }}</div>
                    <div class="text-[11px] text-slate-400 mt-1">Rekomendasi: &le; 0.1</div>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap justify-between text-xs text-slate-600 bg-slate-50 p-3 rounded-lg border border-slate-200">
                <div><strong>First Contentful Paint:</strong> {{ $fcp }}</div>
                <div><strong>Speed Index:</strong> {{ $speedIndex }}</div>
            </div>
        </div>

        <!-- Section 3: Top Issues -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 border-b pb-2">Top Issues (Masalah Performa Utama)</h2>

            @if(count($topIssues) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-xs uppercase font-semibold">
                                <th class="p-3 text-center w-24">Impact</th>
                                <th class="p-3">Temuan Audit / Rekomendasi</th>
                                <th class="p-3 text-right">Nilai / Ukuran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-sm">
                            @foreach($topIssues as $issue)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="p-3 text-center">
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $issue['badge_class'] }}">
                                            {{ $issue['impact'] }}
                                        </span>
                                    </td>
                                    <td class="p-3 font-medium text-slate-800">{{ $issue['title'] }}</td>
                                    <td class="p-3 text-right text-slate-500 font-mono text-xs">{{ $issue['value'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-6 text-emerald-600 font-semibold text-sm bg-emerald-50 rounded-lg border border-emerald-200">
                    [ AMAN ] Tidak ditemukan masalah performa berimpak tinggi pada website ini!
                </div>
            @endif
        </div>

    </div>

</body>
</html>