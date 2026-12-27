<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_programs', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('degree');
            $table->text('description');
            $table->string('accreditation')->nullable();
            $table->string('credits')->nullable();
            $table->string('duration')->nullable();
            $table->string('icon')->default('menu_book');
            $table->text('overview')->nullable();
            $table->json('curriculum')->nullable();
            $table->json('career')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};
