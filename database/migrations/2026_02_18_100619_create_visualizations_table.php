<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visualizations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('input_image');

            $table->string('output_image')->nullable();

            $table->string('status')->default('pending'); 
            // pending | processing | done | failed

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visualizations');
    }
};
