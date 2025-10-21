<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('beranda', function (Blueprint $table) {
            $table->id();
            $table->string('greeting')->default('Hello, I am Fauzan');
            $table->string('title')->default('Front End Developer');
            $table->text('description');
            $table->string('contact_button_text')->default('Contact Me');
            $table->string('cv_button_text')->default('Download CV');
            $table->string('cv_file_path')->nullable();
            $table->string('profile_image')->default('profil/profileF.jpg');
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('github_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beranda');
    }
};
