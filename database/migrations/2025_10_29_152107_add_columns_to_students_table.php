<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up(): void
{
    Schema::table('students', function (Blueprint $table) {
        $table->date('Hire_date')->nullable()->after('achivment');
        $table->string('specialization', 50)->after('Hire_date');
        $table->enum('status', ['active', 'Graduated', 'Exchange'])->default('active')->after('specialization');
    });
}

    /**
     * Reverse the migrations.
     */
public function down(): void
{
    Schema::table('students', function (Blueprint $table) {
        $table->dropColumn(['Hire_date', 'specialization', 'status']);
    });
}

};
