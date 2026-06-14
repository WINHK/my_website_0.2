<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courseworks', function (Blueprint $table) {
            if (!Schema::hasColumn('courseworks', 'demo_url')) {
                $table->string('demo_url', 500)->nullable()->after('code_url');
            }
            if (!Schema::hasColumn('courseworks', 'code_url')) {
                $table->string('code_url', 500)->nullable()->after('pdf_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('courseworks', function (Blueprint $table) {
            $table->dropColumn(['demo_url', 'code_url']);
        });
    }
};