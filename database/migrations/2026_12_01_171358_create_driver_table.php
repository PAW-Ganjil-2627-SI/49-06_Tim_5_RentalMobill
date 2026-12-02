
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nomor_sim');
            $table->string('status');
            $table->string('no_telepon');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver');
    }
};
