<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('tracking_code')->unique();
            $table->string('barangay');
            $table->string('location');
            $table->string('landmark')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->text('description')->nullable();
            $table->enum('urgency', ['Low', 'Medium', 'High', 'Emergency'])->default('Low');
            $table->json('evidence_paths')->nullable();
            $table->enum('status', [
                'Pending Review',
                'Under Investigation',
                'In Progress',
                'Resolved',
                'Closed',
                'Rejected'
            ])->default('Pending Review');
            $table->string('ip_hash')->nullable();
            $table->string('device_fingerprint')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
