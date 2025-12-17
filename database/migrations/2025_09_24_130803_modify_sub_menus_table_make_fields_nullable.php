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
        Schema::table('sub_menus', function (Blueprint $table) {
            $table->string('sub_title')->nullable()->change();
            $table->string('page_slug')->nullable()->change();
            $table->string('url')->nullable()->change();
            $table->string('icon')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sub_menus', function (Blueprint $table) {
            $table->string('sub_title')->nullable(false)->change();
            $table->string('page_slug')->nullable(false)->change();
            $table->string('url')->nullable(false)->change();
            $table->string('icon')->nullable(false)->change();
        });
    }
};
