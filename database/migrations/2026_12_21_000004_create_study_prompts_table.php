<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_prompts', function (Blueprint $table): void {
            $table->id();
            $table->string('category', 40)->index();
            $table->string('category_title');
            $table->text('category_description');
            $table->string('prompt_text');
            $table->text('sample_response');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_prompts');
    }
};
