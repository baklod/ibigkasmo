<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('forum_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('topics_per_minute')->default(3);
            $table->unsignedInteger('comments_per_minute')->default(10);
            $table->unsignedInteger('default_ban_minutes')->default(30);
            $table->unsignedInteger('auto_ban_minutes')->default(30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forum_settings');
    }
};

