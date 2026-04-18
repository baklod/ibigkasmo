<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->onDelete('cascade');
            $table->text('message');
            $table->enum('status', [
                'Pending Review',
                'Under Investigation',
                'In Progress',
                'Resolved',
                'Closed',
                'Rejected'
            ])->default('Pending Review');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->timestamps();
            
            $table->index('report_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_updates');
    }
};
