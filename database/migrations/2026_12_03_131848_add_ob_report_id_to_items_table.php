<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            // Laporan OB asal barang (kosong jika barang dicatat langsung oleh Security)
            $table->foreignId('ob_report_id')->nullable()->after('reporter_id')
                  ->constrained('ob_reports')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ob_report_id');
        });
    }
};