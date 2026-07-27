<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Analisis - {{ $scan->domain_name }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; margin: 0; padding: 0; }
        .header { background-color: #1e40af; color: #ffffff; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 22px; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 5px 0 0 0; font-size: 12px; opacity: 0.8; }
        
        .container { padding: 20px; }
        
        .meta-table { width: 100%; margin-bottom: 25px; border-collapse: collapse; }
        .meta-table td { padding: 8px 0; font-size: 13px; }
        
        .card-table { width: 100%; border-collapse: separate; border-spacing: 15px; margin-bottom: 20px; }
        .card { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; text-align: center; }
        
        .grade-box { font-size: 42px; font-weight: bold; color: #2563eb; margin: 10px 0; }
        .security-box { font-size: 24px; font-weight: bold; color: #16a34a; margin: 15px 0; text-transform: uppercase; }
        
        .section-title { font-size: 16px; font-weight: bold; border-bottom: 2px solid #1e40af; padding-bottom: 5px; margin-top: 20px; margin-bottom: 15px; color: #1e293b; }
        
        .metrics-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .metrics-table th { background-color: #f1f5f9; color: #475569; padding: 10px; font-size: 12px; border: 1px solid #cbd5e1; }
        .metrics-table td { padding: 12px; font-size: 14px; text-align: center; border: 1px solid #cbd5e1; font-weight: bold; }
        
        .footer { margin-top: 50px; text-align: center; font-size: 11px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 15px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laporan Hasil Analisis Website</h1>
        <p>Generated automatically by Web Analyzer System</p>
    </div>

    <div class="container">
        <table class="meta-table">
            <tr>
                <td width="60%"><strong>Domain Target:</strong> {{ $scan->domain_name }}</td>
                <td width="40%" align="right"><strong>Tanggal Analisis:</strong> {{ $scan->created_at->format('d M Y, H:i') }}</td>
            </tr>
            <tr>
                <td colspan="2"><strong>URL Lengkap:</strong> {{ $scan->target_url }}</td>
            </tr>
        </table>

        <div class="section-title">Ringkasan Utama</div>

        <!-- Layout 2 Kolom menggunakan Tabel -->
        <table class="card-table">
            <tr>
                <td width="50%" class="card" style="background-color: #eff6ff; border-color: #bfdbfe;">
                    <div style="font-size: 12px; color: #1e40af; font-weight: bold;">GTmetrix Grade & Score</div>
                    <div class="grade-box">{{ $scan->gtmetrix_grade ?? '-' }}</div>
                    <div style="font-size: 13px; color: #475569;">Performance Score: <strong>{{ $scan->performance_score }}%</strong></div>
                </td>
                <td width="50%" class="card" style="background-color: #f0fdf4; border-color: #bbf7d0;">
                    <div style="font-size: 12px; color: #166534; font-weight: bold;">Status Keamanan (VirusTotal)</div>
                    <div class="security-box">{{ $scan->security_status }}</div>
                    <div style="font-size: 13px; color: #475569;">Malicious Detections: <strong>{{ $scan->malicious_count }}</strong></div>
                </td>
            </tr>
        </table>

        <div class="section-title">Metrik Performa Web Vitals</div>

        <table class="metrics-table">
            <thead>
                <tr>
                    <th>Largest Contentful Paint (LCP)</th>
                    <th>Total Blocking Time (TBT)</th>
                    <th>Cumulative Layout Shift (CLS)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $scan->lcp_value }}</td>
                    <td>{{ $scan->tbt_value }}</td>
                    <td>{{ $scan->cls_value }}</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            Dokumen ini dibuat secara otomatis dan sah sebagai hasil pengujian keamanan dan performa web.<br>
            © {{ date('Y') }} Web Analyzer - Internal IT Project.
        </div>
    </div>

</body>
</html>