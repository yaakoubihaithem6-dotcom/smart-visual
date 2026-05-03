<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('visualizations')) {
            return;
        }

        Schema::create('visualizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            $table->string('input_path');              // rooms/xxx.jpg ou selfie/xxx.jpg
            $table->string('result_path')->nullable(); // visualisations/result_x.png ou mock_results/...
            $table->string('status')->default('processing'); // processing|done|failed
            $table->text('error')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visualizations');
    }
};