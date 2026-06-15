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
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained('users', 'id')->onDelete('cascade');
            $table->foreignId('university_id')->constrained('universities', 'id')->onDelete('cascade');

            $table->string('student_id');
            $table->string('major')->nullable();
            $table->year('batch_year')->nullable();

            $table->date('date_of_birth')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->unique(['university_id', 'student_id']);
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
