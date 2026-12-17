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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // Student full name
            $table->string('email')->unique(); // Student email (optional)
            $table->string('achivment');
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->float('gpa', 3, 2)->default(0); // GPA for ranking top students
            $table->string('image')->nullable();    // Optional profile image
            
            $table->timestamps();                   // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
