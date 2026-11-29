<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id('id_pembayaran');

            $table->foreignId('id_servis_pelanggan')
                ->constrained('daftar_services', 'id_servis_pelanggan')
                ->cascadeOnDelete();

            $table->decimal('jumlah_biaya_servis', 12, 2);

            $table->enum('jenis_pembayaran', [
                'Tunai',
                'Transfer',
                'QRIS'
            ]);

            $table->string('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
