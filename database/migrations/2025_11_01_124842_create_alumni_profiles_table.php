<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('alumni_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('student_number')->nullable();
            $table->string('course')->nullable();
            $table->string('batch')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('address')->nullable();
            $table->string('email_alt')->nullable();
            $table->string('employer')->nullable();
            $table->string('position')->nullable();
            $table->enum('employment_status', ['employed', 'unemployed', 'self-employed', 'others'])->nullable();
            // $table->text('bio')->nullable();
            $table->string('profile_photo')->nullable();
            $table->timestamps();

            // Relationship to users table
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('alumni_profiles');
    }
};
