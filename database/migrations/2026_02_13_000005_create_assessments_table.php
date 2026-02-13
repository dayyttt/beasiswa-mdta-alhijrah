<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->foreignId('criteria_id')->constrained('criteria')->onDelete('cascade');
            $table->decimal('value', 12, 2); // Ubah dari 8,2 ke 12,2 untuk menampung nilai lebih besar
            $table->timestamps();
            
            $table->unique(['application_id', 'criteria_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
