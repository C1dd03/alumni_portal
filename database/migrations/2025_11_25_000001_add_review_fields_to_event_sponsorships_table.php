<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('event_sponsorships', function (Blueprint $table) {
            $table->string('proof_of_payment')->nullable()->after('reference_number');
            $table->text('review_notes')->nullable()->after('proof_of_payment');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null')->after('review_notes');
            $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
        });
        
        // Update the status enum to include 'rejected'
        DB::statement("ALTER TABLE event_sponsorships MODIFY COLUMN status ENUM('pending', 'confirmed', 'cancelled', 'rejected') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_sponsorships', function (Blueprint $table) {
            $table->dropForeign(['reviewed_by']);
            $table->dropColumn(['proof_of_payment', 'review_notes', 'reviewed_by', 'reviewed_at']);
        });
        
        // Revert the status enum back to original
        DB::statement("ALTER TABLE event_sponsorships MODIFY COLUMN status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending'");
    }
};
