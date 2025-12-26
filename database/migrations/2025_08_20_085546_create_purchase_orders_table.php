<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('po_number')->unique();
            $table->string('nama_konsumen');
            $table->string('jenis_po');
            $table->string('file')->nullable();
            $table->integer('jumlah');
            $table->decimal('meteran', 8, 2);
            $table->date('tanggal_order');
            $table->date('deadline');
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->enum('current_stage', ['desain', 'printing', 'press', 'qc', 'pengiriman', 'selesai'])->default('desain');
            $table->tinyInteger('active')->default(1); // 1 = belum selesai, 2 = selesai
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('purchase_orders');
    }
};