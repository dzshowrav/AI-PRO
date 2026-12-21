<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feature_slides', function (Blueprint $table): void {
            $table->id();
            $table->string('section', 40)->index();
            $table->string('title');
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->string('badge')->nullable();
            $table->json('meta')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feature_slides');
    }
};
