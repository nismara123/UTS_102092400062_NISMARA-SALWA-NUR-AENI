<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengadaan_stok_id')
                  ->constrained('pengadaan_stok')
                  ->onDelete('cascade');

            $table->string('kode_pembayaran')->unique();

            $table->string('metode_pembayaran')->nullable();

            $table->decimal('jumlah_bayar',15,2);

            $table->enum('status_pembayaran',[
                'pending',
                'lunas',
                'gagal'
            ])->default('pending');

            $table->string('transaction_id')->nullable();

            $table->text('snap_token')->nullable();

            $table->timestamp('tanggal_bayar')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembayaran');
    }
};
