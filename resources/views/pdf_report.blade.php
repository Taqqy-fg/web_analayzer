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
        
        /* Tabel Informasi Tanpa Border */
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
        
        /* Tabel Data / Word-style */
        .word-table { width: 100%; border-collapse: collapse; border: 1px solid #94a3b8; margin-bottom: 15px; }
        .word-table th { background-color: #f1f5f9; color: #1e293b; font-size: 11px; font-weight: bold; text-transform: uppercase; border: 1px solid #94a3b8; padding: 8px 10px; text-align: left; }
        .word-table td { border: 1px solid #cbd5e1; padding: 8px 10px; font-size: 11px; color: #334155; }
        
        /* Khusus Web Vitals (Center Text) */
        .vitals-td { text-align: center; font-size: 15px; font-weight: bold; }
        
        /* Badge Impact */
        .badge { padding: 3px 6px; border-radius: 3px; font-size: 9px; font-weight: bold; color: #fff; text-transform: uppercase; }
        .bg-high { background-color: #ef4444; }
        .bg-med { background-color: #f59e0b; }
        
        /* Analisis Naratif & List Rekomendasi (Gaya Baru) */
        .analisis-text p { font-size: 11px; color: #334155; line-height: 1.6; text-align: justify; margin-top: 0; margin-bottom: 8px; }
        .rekomendasi-list { font-size: 11px; color: #334155; line-height: 1.6; margin-top: 0; padding-left: 0; list-style-position: inside; }
        .rekomendasi-list li { margin-bottom: 4px; }

        /* Footer */
        .footer { margin-top: 25px; text-align: center; font-size: 10px; color: #64748b; border-top: 1px solid #cbd5e1; padding-top: 10px; }
    </style>
</head>
<body>

    @php
        // Ambil Data Metrik
        $lh = json_decode($scan->raw_json_lighthouse, true);
        $audits = $lh['lighthouseResult']['audits'] ?? [];
        $categories = $lh['lighthouseResult']['categories'] ?? [];
        
        $structureScore = isset($categories['best-practices']['score']) ? round($categories['best-practices']['score'] * 100) : ($scan->performance_score ?? 0);
        $fcp = $audits['first-contentful-paint']['displayValue'] ?? '-';
        $speedIndex = $audits['speed-index']['displayValue'] ?? '-';
        $totalSize = $audits['total-byte-weight']['displayValue'] ?? 'N/A';
        
        // Loop Masalah / Issues
        $topIssues = [];
        $highIssuesCount = 0;
        
        if (!empty($audits)) {
            foreach ($audits as $key => $audit) {
                if (isset($audit['score']) && $audit['score'] !== null && $audit['score'] < 0.9 && isset($audit['title']) && isset($audit['displayValue'])) {
                    if (!in_array($key, ['first-contentful-paint', 'largest-contentful-paint', 'cumulative-layout-shift', 'total-blocking-time', 'interactive', 'speed-index'])) {
                        $isHigh = $audit['score'] < 0.5;
                        if($isHigh) $highIssuesCount++;
                        
                        $topIssues[] = [
                            'title' => $audit['title'],
                            'value' => $audit['displayValue'],
                            'score' => $audit['score'],
                            'impact' => $isHigh ? 'HIGH' : 'MED-LOW',
                            'badge_class' => $isHigh ? 'bg-high' : 'bg-med'
                        ];
                    }
                }
            }
        }
        $topIssuesArray = array_slice($topIssues, 0, 5); // Simpan top 5 untuk tabel
        
        $gradeClass = 'grade-' . ($scan->gtmetrix_grade ?? 'F');
        $grade = $scan->gtmetrix_grade ?? '-';
        $score = $scan->performance_score ?? 0;

        // --- LOGIKA GAYA BARU: ANALISIS HASIL AUDIT ---
        $kategoriPerf = $score >= 80 ? 'Sangat Baik' : ($score >= 50 ? 'Cukup' : 'Kurang');
        $descPerf = $score >= 80 
            ? 'sangat responsif, sehingga kecepatan dan pengalaman pengguna sudah sangat optimal.' 
            : ($score >= 50 
                ? 'cukup, tetapi beberapa aspek masih perlu ditingkatkan agar kecepatan dan pengalaman pengguna menjadi lebih baik.' 
                : 'lambat, sehingga membutuhkan optimasi menyeluruh agar kecepatan dan pengalaman pengguna menjadi lebih baik.');
        
        // --- LOGIKA GAYA BARU: REKOMENDASI PERBAIKAN ---
        $rekomendasi = [];
        if ($scan->security_status != 'clean') {
            $rekomendasi[] = "Segera lakukan audit keamanan mendalam karena terdeteksi " . $scan->malicious_count . " indikasi berbahaya pada domain/URL target.";
        }
        
        // Ambil dari Top Issues jika ada
        foreach(array_slice($topIssues, 0, 3) as $issue) {
            $rekomendasi[] = "Optimalkan bagian berikut: " . $issue['title'] . " untuk menghemat " . $issue['value'] . ".";
        }
        
        // Tambahan standar jika rekomendasi masih sedikit
        if (count($rekomendasi) < 3) {
            $rekomendasi[] = "Aktifkan kompresi Gzip, Brotli, atau Zstandard untuk mengurangi ukuran data yang dikirim server.";
            $rekomendasi[] = "Gunakan format gambar modern (WebP/AVIF) dan pastikan ukurannya efisien.";
            if ($score < 70) {
                $rekomendasi[] = "Evaluasi skrip pihak ketiga dan JavaScript yang membebani eksekusi main-thread pada browser.";
            }
        }
        // Batasi 4 rekomendasi maksimal agar rapi
        $rekomendasi = array_slice($rekomendasi, 0, 4);
    @endphp

    <!-- Header Laporan -->
    <div class="header">
        <h1>Laporan Hasil Analisis Performa Web</h1>
        <p>Generated automatically by Web Analyzer System</p>
    </div>

    <!-- Tabel Informasi Target -->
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

    <!-- Tabel Web Vitals -->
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

    <!-- Tabel Top Issues -->
    <table class="word-table" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th width="15%" style="text-align: center;">Impact</th>
                <th width="60%">Temuan Audit / Rekomendasi</th>
                <th width="25%" style="text-align: right;">Nilai / Ukuran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topIssuesArray as $issue)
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

    <!-- ANALISIS HASIL AUDIT (Gaya Baru) -->
    <div class="section-title">Analisis Hasil Audit</div>
    <div class="analisis-text">
        <p>Website <strong>{{ $scan->domain_name }}</strong> memperoleh Performance Score <strong>{{ $score }}/100</strong> dengan kategori <strong>{{ $kategoriPerf }}</strong>. Website memiliki performa yang {{ $descPerf }}</p>
        
        <p>Pengujian ini mencakup metrik Performance, Structure, Core Web Vitals, dan pemeriksaan keamanan menggunakan VirusTotal untuk menilai kecepatan interaksi halaman, penerapan standar web, kesiapan performa, serta perlindungan terhadap pengunjung dari ancaman berbahaya.</p>
        
        <p>Pada aspek keamanan, website terverifikasi <strong>{{ $scan->security_status == 'clean' ? 'AMAN' : 'BERBAHAYA' }}</strong>. Temuan pada bagian Top Issues dapat dijadikan tolok ukur utama sebagai prioritas perbaikan performa sistem kedepannya.</p>
    </div>

    <!-- REKOMENDASI PERBAIKAN (Gaya Baru) -->
    <div class="section-title">Rekomendasi Perbaikan</div>
    <ol class="rekomendasi-list">
        @foreach($rekomendasi as $rec)
            <li>{{ $rec }}</li>
        @endforeach
    </ol>

    <!-- Footer -->
    <div class="footer">
        Dokumen ini dibuat otomatis berdasarkan hasil pengujian performa, Web Vitals, dan konfigurasi keamanan VirusTotal.<br>
        © {{ date('Y') }} Web Analyzer System - Internal Project.
    </div>

</body>
</html>