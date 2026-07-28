<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Analisis - {{ $scan->domain_name }}</title>
    <style>
        @page { margin: 30px; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #1e293b; margin: 0; padding: 0; font-size: 12px; }
        
        /* Header styling */
        .header { background-color: #1e40af; color: #ffffff; padding: 20px; text-align: center; border-radius: 6px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 5px 0 0 0; font-size: 11px; opacity: 0.85; }
        
        /* Table Layouts */
        .w-full { width: 100%; border-collapse: collapse; }
        .mb-4 { margin-bottom: 15px; }
        
        /* Info Meta */
        .meta-table td { padding: 6px 0; font-size: 12px; border-bottom: 1px dashed #cbd5e1; }
        
        /* Section Title */
        .section-title { font-size: 14px; font-weight: bold; color: #1e40af; border-bottom: 2px solid #1e40af; padding-bottom: 5px; margin-top: 20px; margin-bottom: 12px; text-transform: uppercase; }
        
        /* Cards using Tables */
        .card-table { width: 100%; border-collapse: separate; border-spacing: 10px; margin-left: -10px; margin-right: -10px; }
        .card { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; text-align: center; vertical-align: middle; }
        
        /* Grade Styles */
        .grade-box { font-size: 48px; font-weight: bold; margin: 10px 0; }
        .grade-A { color: #10b981; } .grade-B { color: #3b82f6; } .grade-C { color: #f59e0b; }
        .grade-D { color: #f97316; } .grade-E, .grade-F { color: #ef4444; }
        
        /* Security Styles */
        .sec-clean { color: #10b981; font-weight: bold; font-size: 20px; }
        .sec-danger { color: #ef4444; font-weight: bold; font-size: 20px; }
        
        /* Web Vitals Table */
        .vitals-table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        .vitals-table th { background-color: #f1f5f9; color: #475569; padding: 10px; font-size: 11px; border: 1px solid #cbd5e1; text-transform: uppercase; }
        .vitals-table td { padding: 12px; font-size: 16px; text-align: center; border: 1px solid #cbd5e1; font-weight: bold; }
        
        /* Top Issues Table */
        .issues-table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        .issues-table th { background-color: #f8fafc; text-align: left; padding: 8px; font-size: 11px; border-bottom: 2px solid #cbd5e1; color: #64748b; }
        .issues-table td { padding: 8px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
        
        .badge { padding: 3px 6px; border-radius: 4px; font-size: 9px; font-weight: bold; color: #fff; text-transform: uppercase; }
        .bg-high { background-color: #ef4444; }
        .bg-med { background-color: #f59e0b; }
        
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>

    @php
        // Decode JSON Lighthouse untuk mengambil data ekstra di PDF
        $lh = json_decode($scan->raw_json_lighthouse, true);
        $audits = $lh['lighthouseResult']['audits'] ?? [];
        $categories = $lh['lighthouseResult']['categories'] ?? [];
        
        $structureScore = isset($categories['best-practices']['score']) ? round($categories['best-practices']['score'] * 100) : ($scan->performance_score ?? 0);
        $fcp = $audits['first-contentful-paint']['displayValue'] ?? '-';
        $speedIndex = $audits['speed-index']['displayValue'] ?? '-';
        $totalSize = $audits['total-byte-weight']['displayValue'] ?? 'N/A';
        
        // Menyaring Top Issues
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
                            'badge_class' => $audit['score'] < 0.5 ? 'bg-high' : 'bg-med'
                        ];
                    }
                }
            }
        }
        $topIssues = array_slice($topIssues, 0, 5);
        
        $gradeClass = 'grade-' . ($scan->gtmetrix_grade ?? 'F');
    @endphp

    <div class="header">
        <h1>Laporan Hasil Analisis Performa Web</h1>
        <p>Generated automatically by Web Analyzer System (GTmetrix Style Report)</p>
    </div>

    <!-- Informasi Target -->
    <table class="w-full meta-table mb-4">
        <tr>
            <td width="60%"><strong>Domain Target:</strong> <span style="color: #1e40af;">{{ $scan->domain_name }}</span></td>
            <td width="40%" align="right"><strong>Tanggal Analisis:</strong> {{ $scan->created_at->format('d M Y, H:i') }}</td>
        </tr>
        <tr>
            <td><strong>URL Lengkap:</strong> {{ $scan->target_url }}</td>
            <td align="right"><strong>Total Page Size:</strong> {{ $totalSize }}</td>
        </tr>
    </table>

    <div class="section-title">Ringkasan Utama (Performance & Security)</div>

    <!-- Layout 2 Kolom menggunakan Tabel -->
    <table class="card-table">
        <tr>
            <td width="50%" class="card" style="background-color: #eff6ff; border-color: #bfdbfe;">
                <div style="font-size: 11px; color: #1e40af; font-weight: bold; text-transform: uppercase;">GTmetrix Grade</div>
                <div class="grade-box {{ $gradeClass }}">{{ $scan->gtmetrix_grade ?? '-' }}</div>
                <div style="font-size: 12px; color: #334155; margin-top: 5px;">
                    Performance: <strong>{{ $scan->performance_score }}%</strong> | Structure: <strong>{{ $structureScore }}%</strong>
                </div>
            </td>
            <td width="50%" class="card" style="background-color: #f0fdf4; border-color: #bbf7d0;">
                <div style="font-size: 11px; color: #166534; font-weight: bold; text-transform: uppercase;">Status VirusTotal</div>
                <div style="margin: 25px 0;">
                    @if($scan->security_status == 'clean')
                        <span class="sec-clean">✅ CLEAN / AMAN</span>
                    @else
                        <span class="sec-danger">⚠️ {{ strtoupper($scan->security_status) }}</span>
                    @endif
                </div>
                <div style="font-size: 12px; color: #334155;">
                    Malicious Detections: <strong>{{ $scan->malicious_count }} flag(s)</strong>
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">Metrik Web Vitals & Kecepatan</div>

    <!-- Web Vitals Table -->
    <table class="vitals-table mb-4">
        <thead>
            <tr>
                <th>Largest Contentful Paint (LCP)</th>
                <th>Total Blocking Time (TBT)</th>
                <th>Cumulative Layout Shift (CLS)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="color: #ef4444;">{{ $scan->lcp_value }}</td>
                <td style="color: #f59e0b;">{{ $scan->tbt_value }}</td>
                <td style="color: #10b981;">{{ $scan->cls_value }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Speed Timestamps -->
    <table class="w-full" style="background-color: #f8fafc; border: 1px solid #cbd5e1; padding: 10px; border-radius: 4px; font-size: 11px;">
        <tr>
            <td width="50%" align="center">⏱️ First Contentful Paint: <strong>{{ $fcp }}</strong></td>
            <td width="50%" align="center">⚡ Speed Index: <strong>{{ $speedIndex }}</strong></td>
        </tr>
    </table>

    <div class="section-title">Top Issues (Masalah Performa Utama)</div>

    <!-- Top Issues Table -->
    <table class="issues-table">
        <thead>
            <tr>
                <th width="15%">Impact</th>
                <th width="60%">Temuan Audit / Rekomendasi</th>
                <th width="25%" align="right">Nilai / Ukuran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topIssues as $issue)
                <tr>
                    <td><span class="badge {{ $issue['badge_class'] }}">{{ $issue['impact'] }}</span></td>
                    <td style="font-weight: bold; color: #334155;">{{ $issue['title'] }}</td>
                    <td align="right" style="color: #64748b;">{{ $issue['value'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" align="center" style="padding: 15px; color: #10b981; font-weight: bold;">
                        🎉 Tidak ditemukan masalah performa berimpak tinggi pada website ini!
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat secara otomatis dan sah sebagai hasil pengujian keamanan dan performa web.<br>
        © {{ date('Y') }} Web Analyzer System - Internal IT Project.
    </div>

</body>
</html>