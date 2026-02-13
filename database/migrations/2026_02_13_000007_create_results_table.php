<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->onDelete('cascade');
            $table->enum('method', ['ahp', 'saw']);
            $table->decimal('score', 10, 6);
            $table->integer('rank')->nullable();
            $table->json('calculation_details')->nullable();
            $table->timestamps();
            
            $table->unique(['application_id', 'method']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};
