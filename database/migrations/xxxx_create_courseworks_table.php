<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courseworks', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('course_name');
            $table->string('assignment_title');
            $table->text('description')->nullable();
            $table->json('tech_stack')->nullable();
            $table->string('semester');
            $table->string('pdf_url')->nullable();
            $table->string('code_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courseworks');
    }
};