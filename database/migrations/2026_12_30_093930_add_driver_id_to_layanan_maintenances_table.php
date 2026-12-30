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
    Schema::table('layanan_maintenances', function (Blueprint $table) {
        $table->foreignId('driver_id')->nullable()->constrained('driver')->nullOnDelete();
    });
}

public function down(): void
{
    Schema::table('layanan_maintenances', function (Blueprint $table) {
        $table->dropConstrainedForeignId('driver_id');
    });
}
};
