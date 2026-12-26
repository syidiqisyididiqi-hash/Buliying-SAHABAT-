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
        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('title', 150);

            $table->string('category', 100);

            $table->longText('content');

            $table->string('thumbnail', 255)->nullable();

            $table->string('media_url', 255)->nullable();

            $table->enum('status', [
                        'Draft',
                        'Published'
                    ])->default('Draft');

            $table->timestamp('published_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('educations');
    }
};
