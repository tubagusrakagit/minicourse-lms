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
    Schema::create('course_modules', function (Blueprint $table) {
        $table->id();
        // Relasi ke Course
        $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');

        $table->string('title');
        $table->enum('type', ['video', 'text'])->default('text');
        $table->string('video_url')->nullable(); // Link YouTube
        $table->longText('content')->nullable(); // Materi Teks

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_modules');
    }
};
