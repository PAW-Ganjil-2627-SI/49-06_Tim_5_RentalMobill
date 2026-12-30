<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_paket_rental', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_id');
            $table->unsignedBigInteger('paket_rental_id');
            $table->timestamps();

            $table->foreign('driver_id')
                ->references('id')
                ->on('driver')
                ->onDelete('cascade');

            $table->foreign('paket_rental_id')
                ->references('id')
                ->on('paket_rental')
                ->onDelete('cascade');

            $table->unique(['driver_id', 'paket_rental_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_paket_rental');
    }
};