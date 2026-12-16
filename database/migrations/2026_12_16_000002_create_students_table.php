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
            $table->string('roll_number', 30)->unique();
            $table->string('name', 120);
            $table->string('father_name', 120);
            $table->string('mother_name', 120);
            $table->date('dob');
            $table->string('gender', 20)->default('Male');
            $table->string('class_name', 20)->default('10th');
            $table->string('section', 10)->default('A');
            $table->string('status', 20)->default('active');
            $table->timestamps();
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
