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
        Schema::create('courses', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('description')->nullable();
    $table->decimal('price', 8, 2)->default(0);
    $table->integer('hours')->default(0);
    $table->string('image')->nullable();

    // Relations
    $table->foreignId('category_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Professeur

    // Dates et statut
    $table->date('date_debut')->nullable();
    $table->date('date_fin')->nullable();
    $table->string('status')->default('en_attente'); // en_attente, encours, fin

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
