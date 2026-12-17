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
        Schema::create('contact_forms', function (Blueprint $table) {
            $table->id();

            $table->string('first_name');        // Required - user's first name
            $table->string('last_name');         // Required - user's last name
            $table->string('email')->unique();   // Required - must be valid email
            $table->string('phone')->nullable(); // Optional - can be (07) ******** or +93 7 ********
            $table->text('message');             // Required - up to 500 characters

            $table->timestamps();                // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_forms');
    }
};
