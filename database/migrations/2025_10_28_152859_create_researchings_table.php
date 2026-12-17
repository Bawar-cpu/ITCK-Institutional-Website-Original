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
    Schema::create('researchings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
        $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
        $table->string('title');
        $table->text('description')->nullable();
        $table->string('file_path')->nullable();
         $table->enum('research_type', ['AI', 'Machine Learning', 'Data Science'])->default('AI');
        $table->enum('status', ['Ongoing', 'Completed', 'Published'])->default('Ongoing');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('researchings');
    }
};
