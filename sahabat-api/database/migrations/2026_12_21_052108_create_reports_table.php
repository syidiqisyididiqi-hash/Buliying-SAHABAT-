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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

                $table->string('report_code', 30)->unique();
            $table->date('incident_date');
            $table->time('incident_time')->nullable();
            $table->string('incident_location', 255);
            $table->text('chronology');
            $table->string('alleged_perpetrator', 255)->nullable();
            $table->text('witnesses')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->enum('status', [
                    'Menunggu',
                    'Diproses',
                    'Selesai',
                    'Ditolak'
                ])->default('Menunggu');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
