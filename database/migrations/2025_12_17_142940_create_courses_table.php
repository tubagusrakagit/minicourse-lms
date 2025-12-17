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
        Schema::create('courses', function (Blueprint $table) {
        $table->id();
        // Relasi ke User (Mentor/Admin yg buat kelas)
        $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');

        $table->string('title');
        $table->string('slug')->unique(); // Untuk URL SEO friendly
        $table->string('thumbnail')->nullable(); // Path gambar
        $table->enum('access_type', ['free', 'premium'])->default('free');
        $table->integer('price')->default(0);
        $table->text('description')->nullable();

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
