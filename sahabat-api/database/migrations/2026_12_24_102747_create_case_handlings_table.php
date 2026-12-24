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
        Schema::create('case_handlings', function (Blueprint $table) {
            $table->id();
             $table->foreignId('report_id')
                ->unique()
                ->constrained('reports')
                ->restrictOnDelete();

            $table->foreignId('counselor_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->enum('status', [
                'Belum Ditangani',
                'Dalam Penanganan',
                'Menunggu Konseling',
                'Selesai',
            ])->default('Belum Ditangani');
            
            $table->text('outcome')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_handlings');
    }
};
