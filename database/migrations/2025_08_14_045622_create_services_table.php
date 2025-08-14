<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel customers
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('device_type')->comment('Contoh: Laptop Acer Aspire 5');
            $table->text('problem_description');
            $table->enum('status', ['Masuk', 'Pengecekan', 'Dikerjakan', 'Selesai', 'Diambil'])->default('Masuk');
            $table->decimal('cost', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};