<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_publisher_settings', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->unsignedTinyInteger('manual_limit')->default(4);
            $table->unsignedTinyInteger('automatic_limit')->default(1);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_publisher_settings');
    }
};
