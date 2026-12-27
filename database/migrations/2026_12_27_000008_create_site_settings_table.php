<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('hero_badge')->nullable();
            $table->string('hero_title');
            $table->text('hero_subtitle');
            $table->string('hero_image_path')->nullable();
            $table->string('welcome_title')->nullable();
            $table->text('welcome_text');
            $table->text('welcome_subtext')->nullable();
            $table->string('rector_name')->nullable();
            $table->string('rector_title')->nullable();
            $table->string('rector_period')->nullable();
            $table->string('rector_image_path')->nullable();
            $table->text('vision');
            $table->text('mission');
            $table->json('missions')->nullable();
            $table->json('values')->nullable();
            $table->json('stats')->nullable();
            $table->text('address')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
