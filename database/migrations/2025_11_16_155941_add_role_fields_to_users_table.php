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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'sub_admin', 'alumni'])->default('alumni')->after('email');
            $table->enum('status', ['pending', 'active', 'inactive', 'deactivated'])->default('pending')->after('role');
            $table->string('first_name')->nullable()->after('name');
            $table->string('middle_name')->nullable()->after('first_name');
            $table->string('last_name')->nullable()->after('middle_name');
            $table->string('student_number')->nullable()->after('last_name');
            $table->string('contact_number')->nullable()->after('student_number');
            $table->text('address')->nullable()->after('contact_number');
            $table->string('email_alt')->nullable()->after('address');
            $table->string('profile_picture')->nullable()->after('email_alt');
            $table->string('course')->nullable()->after('profile_picture');
            $table->string('batch_year')->nullable()->after('course');
            $table->string('employer')->nullable()->after('batch_year');
            $table->string('position')->nullable()->after('employer');
            $table->string('employment_status')->nullable()->after('position');
            $table->unsignedBigInteger('organization_id')->nullable()->after('employment_status');
            $table->timestamp('last_login_at')->nullable()->after('organization_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'status', 'first_name', 'middle_name', 'last_name',
                'student_number', 'contact_number', 'address', 'email_alt',
                'profile_picture', 'course', 'batch_year', 'employer',
                'position', 'employment_status', 'organization_id', 'last_login_at'
            ]);
        });
    }
};
