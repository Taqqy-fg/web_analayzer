<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AnalyzerService;
use App\Models\ScanResult;
use Barryvdh\DomPDF\Facade\Pdf;

class AnalyzerController extends Controller
{
    protected $analyzerService;

    public function __construct(AnalyzerService $analyzerService)
    {
        $this->analyzerService = $analyzerService;
    }

    // Menampilkan halaman utama beserta 10 riwayat scan terakhir
    public function index()
    {
        $scans = ScanResult::latest()->take(10)->get();
        return view('dashboard', compact('scans'));
    }

    // Memproses form input URL
    public function store(Request $request)
    {
        $request->validate([
            'url' => 'required|url',
        ], [
            'url.required' => 'URL wajib diisi!',
            'url.url' => 'Format URL tidak valid! Gunakan format http:// atau https://',
        ]);

        $targetUrl = $request->input('url');
        $domain = parse_url($targetUrl, PHP_URL_HOST);
        $domain = preg_replace('/^www\./', '', $domain);

        $scan = ScanResult::create([
            'target_url' => $targetUrl,
            'domain_name' => $domain,
            'gtmetrix_grade' => '-',
            'performance_score' => 0,
            'lcp_value' => '-',
            'tbt_value' => '-',
            'cls_value' => '-',
            'security_status' => 'scanning',
            'malicious_count' => 0,
        ]);

        return redirect()->route('scan.show', $scan->id);
    }

    // Proses analisis via AJAX (dipanggil dari halaman detail)
    public function process($id)
    {
        set_time_limit(120);
        $scan = ScanResult::findOrFail($id);

        if ($scan->security_status !== 'scanning') {
            return response()->json(['status' => 'done']);
        }

        $analysisData = $this->analyzerService->analyzeUrl($scan->target_url);

        if (($analysisData['performance_score'] ?? 0) > 0) {
            $scan->update($analysisData);
        } elseif ($scan->created_at->diffInMinutes(now()) >= 2) {
            $scan->update([
                'gtmetrix_grade' => '-',
                'performance_score' => 0,
                'lcp_value' => '-',
                'tbt_value' => '-',
                'cls_value' => '-',
                'security_status' => 'error',
                'malicious_count' => 0,
            ]);
        }

        return response()->json(['status' => 'done']);
    }

    // Menampilkan halaman detail hasil scan
    public function show($id)
    {
        $scan = ScanResult::findOrFail($id);
        return view('detail', compact('scan'));
    }

    // Export & Preview PDF menggunakan DomPDF
    public function exportPdf($id)
    {
        $scan = ScanResult::findOrFail($id);
        
        $pdf = Pdf::loadView('pdf_report', compact('scan'))->setPaper('a4', 'portrait');
        
        return $pdf->stream('Laporan-Analisis-' . str_replace(['.', '/'], '-', $scan->domain_name) . '.pdf');
    }

    // Export Laporan ke format Microsoft Word (.doc)
    public function exportWord($id)
    {
        $scan = ScanResult::findOrFail($id);

        $fileName = 'Laporan-Analisis-' . str_replace(['.', '/'], '-', $scan->domain_name) . '.doc';

        $headers = [
            'Content-Type'        => 'application/vnd.ms-word',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        // Menggunakan tampilan yang sama dengan PDF agar layout Word rapi
        $content = view('pdf_report', compact('scan'))->render();

        return response($content, 200, $headers);
    }
}