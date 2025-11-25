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
        // Add soft deletes to users table
        Schema::table('users', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to organizations table
        Schema::table('organizations', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to events table
        Schema::table('events', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to announcements table
        Schema::table('announcements', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to event_participants table
        Schema::table('event_participants', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to event_sponsorships table
        Schema::table('event_sponsorships', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('organizations', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('event_participants', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('event_sponsorships', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
