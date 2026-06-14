<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courseworks', function (Blueprint $table) {
            $table->string('grade', 10)->nullable()->after('demo_url');
            $table->string('pdf_path', 500)->nullable()->after('pdf_url');
        });
    }

    public function down(): void
    {
        Schema::table('courseworks', function (Blueprint $table) {
            $table->dropColumn(['grade', 'pdf_path']);
        });
    }
};