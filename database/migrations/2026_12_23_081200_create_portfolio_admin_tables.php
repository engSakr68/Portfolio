<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('photo')->nullable();
            $table->string('avatar')->nullable();
            $table->timestamps();
        });

        Schema::create('portfolio_projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('label');
            $table->string('native_name')->nullable();
            $table->string('glyph', 8);
            $table->string('color', 16);
            $table->string('icon')->nullable();
            $table->json('screenshots');
            $table->string('screenshot_shape')->default('phone');
            $table->string('company')->nullable();
            $table->string('role')->nullable();
            $table->string('category')->nullable();
            $table->json('platforms');
            $table->text('summary');
            $table->json('links');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('portfolio_experiences', function (Blueprint $table) {
            $table->id();
            $table->string('period');
            $table->string('role');
            $table->string('company');
            $table->string('logo')->nullable();
            $table->string('initials', 8);
            $table->string('context')->nullable();
            $table->json('highlights');
            $table->json('tags');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('portfolio_cvs', function (Blueprint $table) {
            $table->id();
            $table->string('disk');
            $table->string('path');
            $table->string('original_name');
            $table->timestamps();
        });

        Schema::create('admin_otp_codes', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('code_hash');
            $table->timestamp('expires_at');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('consumed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_otp_codes');
        Schema::dropIfExists('portfolio_cvs');
        Schema::dropIfExists('portfolio_experiences');
        Schema::dropIfExists('portfolio_projects');
        Schema::dropIfExists('portfolio_profiles');
    }
};
