<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mobils', function (Blueprint $table) {
            $table->foreignId('bengkel_id')
                ->nullable()
                ->constrained('layanan_maintenances')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('mobils', function (Blueprint $table) {
            $table->dropForeign(['bengkel_id']);
            $table->dropColumn('bengkel_id');
        });
    }
};