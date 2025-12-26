<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stage_transitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained()->onDelete('cascade');
            $table->enum('from_stage', ['desain', 'printing', 'press', 'qc', 'pengiriman', 'selesai'])->nullable();
            $table->enum('to_stage', ['desain', 'printing', 'press', 'qc', 'pengiriman', 'selesai']);
            $table->foreignId('transitioned_by')->constrained('users');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stage_transitions');
    }
};