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
        Schema::create('handling_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_handling_id')
                ->constrained('case_handlings')
                ->cascadeOnDelete();

            $table->foreignId('counselor_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('note');

            $table->string('visibility', 20)->default('internal');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('handling_notes');
    }
};
