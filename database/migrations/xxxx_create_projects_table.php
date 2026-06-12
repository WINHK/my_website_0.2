<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category');
            $table->text('description');
            $table->text('overview')->nullable();
            $table->text('role_description')->nullable();
            $table->json('tech_stack')->nullable();
            $table->json('features')->nullable();
            $table->json('challenges')->nullable();
            $table->json('screenshots')->nullable();
            $table->string('github_url')->nullable();
            $table->string('live_url')->nullable();
            $table->string('report_url')->nullable();
            $table->string('course')->nullable();
            $table->integer('team_size')->nullable();
            $table->string('duration')->nullable();
            $table->string('semester')->nullable();
            $table->string('status')->default('draft'); // draft, published
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};