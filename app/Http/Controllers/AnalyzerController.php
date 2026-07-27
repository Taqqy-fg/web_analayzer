<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AnalyzerService;
use App\Models\ScanResult;
use Barryvdh\DomPDF\Facade\Pdf; // Import DomPDF Facade

class AnalyzerController extends Controller
{
    protected $analyzerService;

    public function __construct(AnalyzerService $analyzerService)
    {
        $this->analyzerService = $analyzerService;
    }

    public function index()
    {
        $scans = ScanResult::latest()->take(10)->get();
        return view('dashboard', compact('scans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'url' => 'required|url',
        ], [
            'url.required' => 'URL wajib diisi!',
            'url.url' => 'Format URL tidak valid! Gunakan format http:// atau https://',
        ]);

        $targetUrl = $request->input('url');
        $analysisData = $this->analyzerService->analyzeUrl($targetUrl);
        $scan = ScanResult::create($analysisData);

        return redirect()->route('scan.show', $scan->id)->with('success', 'Analisis berhasil dilakukan!');
    }

    public function show($id)
    {
        $scan = ScanResult::findOrFail($id);
        return view('detail', compact('scan'));
    }

    // FUNGSI BARU: Generate & Download PDF
    public function exportPdf($id)
    {
        $scan = ScanResult::findOrFail($id);
        
        $pdf = Pdf::loadView('pdf_report', compact('scan'))->setPaper('a4', 'portrait');
        
        // Pakai ->stream() agar tidak langsung ter-download
        return $pdf->stream('Report_Analysis_' . $scan->domain_name . '.pdf');
    }
}