<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('user_nama');
            $table->text('alamat_pengiriman');
            $table->string('paket_tipe');
            $table->string('waktu_makan');
            $table->decimal('total_harga', 12, 0);
            $table->enum('status_pengiriman', ['menunggu', 'dimasak', 'diantar', 'selesai'])->default('menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
