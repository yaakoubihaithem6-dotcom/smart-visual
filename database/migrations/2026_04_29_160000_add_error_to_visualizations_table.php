<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('visualizations', 'error')) {
            Schema::table('visualizations', function (Blueprint $table) {
                $table->text('error')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('visualizations', 'error')) {
            Schema::table('visualizations', function (Blueprint $table) {
                $table->dropColumn('error');
            });
        }
    }
};
