<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AnalyzerService
{
    public function analyzeUrl($url)
    {
        $domain = $this->extractDomain($url);

        $lighthouseData = $this->fetchLighthouse($url);
        $securityData = $this->fetchVirusTotal($domain);

        return [
            'target_url' => $url,
            'domain_name' => $domain,
            'gtmetrix_grade' => $this->calculateGrade($lighthouseData['performance_score'] ?? 0),
            'performance_score' => $lighthouseData['performance_score'] ?? 0,
            'lcp_value' => $lighthouseData['lcp'] ?? '-',
            'tbt_value' => $lighthouseData['tbt'] ?? '-',
            'cls_value' => $lighthouseData['cls'] ?? '-',
            'security_status' => $securityData['status'] ?? 'unknown',
            'malicious_count' => $securityData['malicious_count'] ?? 0,
            'raw_json_lighthouse' => json_encode($lighthouseData['raw'] ?? []),
            'raw_json_virustotal' => json_encode($securityData['raw'] ?? []),
        ];
    }

    private function fetchLighthouse($url)
    {
        try {
            // Menyiapkan parameter API
            $params = [
                'url' => $url,
                'strategy' => 'desktop',
                'category' => 'performance' // HARUS huruf kecil
            ];

            // Opsional: Gunakan Google API Key jika ada di file .env
            if (config('services.pagespeed.api_key')) {
                $params['key'] = config('services.pagespeed.api_key');
            }

            // Menembak API dengan User-Agent agar tidak dianggap bot oleh Google
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
                ])
                ->timeout(25)
                ->get('https://www.googleapis.com/pagespeedonline/v5/runPagespeed', $params);

            if ($response->successful()) {
                $data = $response->json();
                $audits = $data['lighthouseResult']['audits'] ?? [];
                
                // Skor desimal (0.0 - 1.0) dikali 100
                $rawScore = $data['lighthouseResult']['categories']['performance']['score'] ?? 0;
                $score = round($rawScore * 100);

                return [
                    'performance_score' => $score,
                    'lcp' => $audits['largest-contentful-paint']['displayValue'] ?? 'N/A',
                    'tbt' => $audits['total-blocking-time']['displayValue'] ?? 'N/A',
                    'cls' => $audits['cumulative-layout-shift']['displayValue'] ?? 'N/A',
                    'raw' => $data
                ];
            } else {
                // Catat detail error dari Google ke storage/logs/laravel.log
                Log::error("Google PageSpeed Failed! Status Code: " . $response->status() . " | Body: " . $response->body());
            }
        } catch (\Exception $e) {
            Log::error("Lighthouse API Exception: " . $e->getMessage());
        }

        return ['performance_score' => 0, 'lcp' => '-', 'tbt' => '-', 'cls' => '-', 'raw' => null];
    }

    private function fetchVirusTotal($domain)
    {
        try {
            $apiKey = config('services.virustotal.api_key');
            
            if (!$apiKey) return ['status' => 'unknown', 'malicious_count' => 0, 'raw' => null];

            $response = Http::withoutVerifying()
                ->withHeaders(['x-apikey' => $apiKey])
                ->timeout(15)
                ->get("https://www.virustotal.com/api/v3/domains/{$domain}");

            if ($response->successful()) {
                $data = $response->json();
                $stats = $data['data']['attributes']['last_analysis_stats'] ?? [];
                
                $malicious = $stats['malicious'] ?? 0;
                $suspicious = $stats['suspicious'] ?? 0;

                $status = 'clean';
                if ($malicious > 0) $status = 'malicious';
                elseif ($suspicious > 0) $status = 'suspicious';

                return [
                    'status' => $status,
                    'malicious_count' => $malicious,
                    'raw' => $data
                ];
            } else {
                Log::error("VirusTotal API Failed! Status Code: " . $response->status());
            }
        } catch (\Exception $e) {
            Log::error("VirusTotal API Error: " . $e->getMessage());
        }

        return ['status' => 'unknown', 'malicious_count' => 0, 'raw' => null];
    }

    private function calculateGrade($score)
    {
        if ($score >= 90) return 'A';
        if ($score >= 80) return 'B';
        if ($score >= 70) return 'C';
        if ($score >= 60) return 'D';
        if ($score >= 50) return 'E';
        return 'F';
    }

    private function extractDomain($url)
    {
        $parsed = parse_url($url);
        $host = $parsed['host'] ?? $url;
        return preg_replace('/^www\./', '', $host);
    }
}