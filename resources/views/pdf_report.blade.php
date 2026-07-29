<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Analisis - {{ $scan->domain_name }}</title>
    <style>
        @page { margin: 30px; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #1e293b; margin: 0; padding: 0; font-size: 12px; }
        
        /* Header Laporan */
        .header { background-color: #1e40af; color: #ffffff; padding: 18px; text-align: center; border-radius: 4px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; }
        .header p { margin: 5px 0 0 0; font-size: 11px; color: #e0e7ff; }
        
        .w-full { width: 100%; }
        .mb-4 { margin-bottom: 15px; }
        
        /* Section Title */
        .section-title { font-size: 13px; font-weight: bold; color: #1e40af; border-bottom: 2px solid #1e40af; padding-bottom: 5px; margin-top: 20px; margin-bottom: 10px; text-transform: uppercase; }
        
        /* Tabel Informasi Tanpa Border (Clean Layout) */
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .meta-table td { padding: 6px 4px; font-size: 12px; color: #334155; }
        
        /* Tabel Cards Grade & VirusTotal */
        .card-table { width: 100%; border-collapse: separate; border-spacing: 10px; margin-left: -10px; margin-right: -10px; }
        .card { background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 15px; text-align: center; vertical-align: middle; }
        
        .grade-box { font-size: 44px; font-weight: bold; margin: 8px 0; }
        .grade-A { color: #10b981; } .grade-B { color: #3b82f6; } .grade-C { color: #f59e0b; }
        .grade-D { color: #f97316; } .grade-E, .grade-F { color: #ef4444; }
        
        .sec-clean { color: #10b981; font-weight: bold; font-size: 16px; }
        .sec-danger { color: #ef4444; font-weight: bold; font-size: 16px; }
        
        /* Tabel Standar Bawaan Word (Solid Crisp Borders) */
        .word-table { width: 100%; border-collapse: collapse; border: 1px solid #94a3b8; margin-bottom: 15px; }
        .word-table th { background-color: #f1f5f9; color: #1e293b; font-size: 11px; font-weight: bold; text-transform: uppercase; border: 1px solid #94a3b8; padding: 8px 10px; text-align: left; }
        .word-table td { border: 1px solid #cbd5e1; padding: 8px 10px; font-size: 11px; color: #334155; }
        
        /* Khusus Web Vitals (Center Text) */
        .vitals-td { text-align: center; font-size: 15px; font-weight: bold; }
        
        /* Badge Impact */
        .badge { padding: 3px 6px; border-radius: 3px; font-size: 9px; font-weight: bold; color: #fff; text-transform: uppercase; }
        .bg-high { background-color: #ef4444; }
        .bg-med { background-color: #f59e0b; }
        
        /* Tabel Kesimpulan / Summary Box */
        .summary-table { width: 100%; border-collapse: collapse; border: 1px solid #cbd5e1; background-color: #f8fafc; margin-top: 5px; }
        .summary-table td { padding: 12px 14px; font-size: 11px; color: #334155; line-height: 1.6; border: 1px solid #cbd5e1; }
        .summary-title { font-weight: bold; color: #1e293b; font-size: 12px; margin-bottom: 4px; }
        
        /* Footer */
        .footer { margin-top: 25px; text-align: center; font-size: 10px; color: #64748b; border-top: 1px solid #cbd5e1; padding-top: 10px; }
    </style>
</head>
<body>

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
                            'badge_class' => $audit['score'] < 0.5 ? 'bg-high' : 'bg-med'
                        ];
                    }
                }
            }
        }
        $topIssues = array_slice($topIssues, 0, 5);
        
        $gradeClass = 'grade-' . ($scan->gtmetrix_grade ?? 'F');

        // --- LOGIKA KESIMPULAN OTOMATIS (SUMMARY) ---
        // 1. Status Keamanan
        if ($scan->security_status == 'clean') {
            $secSummary = "Website terverifikasi AMAN dari ancaman malware dan phising berdasarkan pemindaian VirusTotal.";
        } else {
            $secSummary = "PERINGATAN KEAMANAN: Website terdeteksi BERBAHAYA atau memiliki indikasi aktivitas mencurigakan (" . ($scan->malicious_count ?? 0) . " deteksi). Segera lakukan audit keamanan mendalam.";
        }

        // 2. Status Performa & Rekomendasi
        $perfScore = $scan->performance_score ?? 0;
        if ($perfScore >= 80 && in_array($scan->gtmetrix_grade, ['A', 'B'])) {
            $perfSummary = "Performa website secara keseluruhan SANGAT BAIK (Grade " . ($scan->gtmetrix_grade ?? '-') . " / Skor " . $perfScore . "%). Waktu muat halaman cepat dan memenuhi standar kenyamanan pengguna.";
            $recSummary = "Pertahankan konfigurasi server dan teknik kompresi aset saat ini. Lakukan pemantauan rutin untuk menjaga stabilitas kecepatan halaman.";
        } elseif ($perfScore >= 50) {
            $perfSummary = "Performa website berada pada tingkat CUKUP / SEDANG (Grade " . ($scan->gtmetrix_grade ?? '-') . " / Skor " . $perfScore . "%), namun masih terdapat penundaan muat (latency) yang dapat mempengaruhi kenyamanan pengunjung.";
            $recSummary = "Disarankan untuk memprioritaskan perbaikan pada daftar 'Top Issues' di atas, khususnya optimasi ukuran aset gambar, pengurangan skrip JavaScript yang tidak terpakai, dan peningkatan waktu respons server.";
        } else {
            $perfSummary = "Performa website tergolong KURANG OPTIMAL / LAMBAT (Grade " . ($scan->gtmetrix_grade ?? '-') . " / Skor " . $perfScore . "%). Halaman membutuhkan waktu yang signifikan untuk dimuat sepenuhnya.";
            $recSummary = "Dibutuhkan optimasi menyeluruh (revamp performa), mencakup kompresi file media, penataan ulang skrip JavaScript/CSS, penerapan caching modern/CDN, serta evaluasi kapabilitas hosting/server.";
        }
    @endphp

    <!-- Header Laporan -->
    <div class="header">
        <h1>Laporan Hasil Analisis Performa Web</h1>
        <p>Generated automatically by Web Analyzer System</p>
    </div>

    <!-- Tabel Informasi Target (Clean Tanpa Border) -->
    <table class="meta-table" cellpadding="4" cellspacing="0">
        <tr>
            <td width="60%"><strong>Domain Target:</strong> <span style="color: #1e40af; font-weight: bold;">{{ $scan->domain_name }}</span></td>
            <td width="40%" align="right"><strong>Tanggal Analisis:</strong> {{ $scan->created_at->format('d M Y, H:i') }}</td>
        </tr>
        <tr>
            <td><strong>URL Lengkap:</strong> {{ $scan->target_url }}</td>
            <td align="right"><strong>Total Page Size:</strong> {{ $totalSize }}</td>
        </tr>
    </table>

    <div class="section-title">Ringkasan Utama (Performance & Security)</div>

    <!-- Layout Kartu Nilai (Grade & Security) -->
    <table class="card-table" cellpadding="10" cellspacing="0">
        <tr>
            <td width="50%" class="card" style="background-color: #eff6ff; border: 1px solid #93c5fd;">
                <div style="font-size: 11px; color: #1e40af; font-weight: bold; text-transform: uppercase;">Grade</div>
                <div class="grade-box {{ $gradeClass }}">{{ $scan->gtmetrix_grade ?? '-' }}</div>
                <div style="font-size: 11px; color: #334155;">
                    Performance: <strong>{{ $scan->performance_score }}%</strong> | Structure: <strong>{{ $structureScore }}%</strong>
                </div>
            </td>
            <td width="50%" class="card" style="background-color: #f0fdf4; border: 1px solid #86efac;">
                <div style="font-size: 11px; color: #166534; font-weight: bold; text-transform: uppercase;">Status Keamanan</div>
                <div style="margin: 20px 0;">
                    @if($scan->security_status == 'clean')
                        <span class="sec-clean">[ AMAN / CLEAN ]</span>
                    @else
                        <span class="sec-danger">[ BERBAHAYA ]</span>
                    @endif
                </div>
                <div style="font-size: 11px; color: #334155;">
                    Malicious Detections: <strong>{{ $scan->malicious_count ?? 0 }} flag(s)</strong>
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">Metrik Web Vitals & Kecepatan</div>

    <!-- Tabel Web Vitals (Standar Word Table) -->
    <table class="word-table" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th style="text-align: center;">Largest Contentful Paint (LCP)</th>
                <th style="text-align: center;">Total Blocking Time (TBT)</th>
                <th style="text-align: center;">Cumulative Layout Shift (CLS)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="vitals-td" style="color: #ef4444;">{{ $scan->lcp_value }}</td>
                <td class="vitals-td" style="color: #f59e0b;">{{ $scan->tbt_value }}</td>
                <td class="vitals-td" style="color: #10b981;">{{ $scan->cls_value }}</td>
            </tr>
            <tr style="background-color: #f8fafc;">
                <td colspan="2" style="font-size: 11px;"><strong>First Contentful Paint:</strong> {{ $fcp }}</td>
                <td style="font-size: 11px;"><strong>Speed Index:</strong> {{ $speedIndex }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Top Issues (Masalah Performa Utama)</div>

    <!-- Tabel Top Issues (Standar Word Table) -->
    <table class="word-table" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th width="15%" style="text-align: center;">Impact</th>
                <th width="60%">Temuan Audit / Rekomendasi</th>
                <th width="25%" style="text-align: right;">Nilai / Ukuran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topIssues as $issue)
                <tr>
                    <td align="center"><span class="badge {{ $issue['badge_class'] }}">{{ $issue['impact'] }}</span></td>
                    <td style="font-weight: bold; color: #1e293b;">{{ $issue['title'] }}</td>
                    <td align="right" style="color: #475569;">{{ $issue['value'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" align="center" style="padding: 15px; color: #10b981; font-weight: bold;">
                        [ AMAN ] Tidak ditemukan masalah performa berimpak tinggi pada website ini!
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- BARU: SECTION KESIMPULAN & REKOMENDASI (SUMMARY) -->
    <div class="section-title">Kesimpulan & Rekomendasi Analisis</div>

    <table class="summary-table" cellpadding="10" cellspacing="0">
        <tr>
            <td>
                <div class="summary-title">[ 1. Evaluasi Keamanan Web ]</div>
                <div style="margin-bottom: 10px;">{{ $secSummary }}</div>

                <div class="summary-title">[ 2. Evaluasi Performa & Struktur ]</div>
                <div style="margin-bottom: 10px;">{{ $perfSummary }}</div>

                <div class="summary-title">[ 3. Rekomendasi Tindakan ]</div>
                <div>{{ $recSummary }}</div>
            </td>
        </tr>
    </table>

    <!-- Footer -->
    <div class="footer">
        Dokumen ini dibuat secara otomatis dan sah sebagai hasil pengujian keamanan dan performa web.<br>
        © {{ date('Y') }} Web Analyzer System - Internal IT Project.
    </div>

</body>
</html>