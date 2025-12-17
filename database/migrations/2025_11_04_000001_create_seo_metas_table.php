<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seo_metas', function (Blueprint $table) {
            $table->id();
            $table->string('school_slug')->index();
            $table->string('slug')->index(); // page slug
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->text('keywords')->nullable();
            $table->longText('head_html')->nullable();
            $table->longText('json_ld')->nullable();
            $table->timestamps();

            $table->unique(['school_slug', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_metas');
    }
};


