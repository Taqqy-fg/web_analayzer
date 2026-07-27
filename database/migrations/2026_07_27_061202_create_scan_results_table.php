<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scan_results', function (Blueprint $table) {
            $table->id();
            
            // 1. Data Input dari User
            $table->string('target_url');  // Menyimpan URL asli (cth: https://google.com)
            $table->string('domain_name'); // Menyimpan nama domain (cth: google.com)
            
            // 2. Hasil Google Lighthouse (Metrik seperti di screenshot GTmetrix)
            $table->string('gtmetrix_grade')->nullable();    // Nilai A, B, C, D, E, atau F
            $table->integer('performance_score')->nullable(); // Angka skor 0 - 100
            $table->string('lcp_value')->nullable();         // Largest Contentful Paint (cth: 6.8s)
            $table->string('tbt_value')->nullable();         // Total Blocking Time (cth: 5.5s)
            $table->string('cls_value')->nullable();         // Cumulative Layout Shift (cth: 0.01)
            
            // 3. Hasil VirusTotal (Fitur Keamanan / Security)
            $table->string('security_status')->default('unknown'); // Status: clean, suspicious, malicious
            $table->integer('malicious_count')->default(0);        // Jumlah anti-virus yang mendeteksi virus
            
            // 4. Data Mentah (Supaya fleksibel kalau mentor minta tambah metrik lain di masa depan)
            $table->longText('raw_json_lighthouse')->nullable();
            $table->longText('raw_json_virustotal')->nullable();
            
            $table->timestamps(); // Otomatis membuat kolom created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scan_results');
    }
};
