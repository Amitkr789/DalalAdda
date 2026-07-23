<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds a NEW field that is completely separate from the existing
     * `status` column:
     *
     *   - `status`           → lifecycle / visibility toggle
     *                          (Active / Blocked / Pending, set from admin,
     *                           or active / suspended, set from the user side)
     *
     *   - `approval_status`  → ADMIN MODERATION field (this migration)
     *                          pending   → newly created, awaiting review
     *                          approved  → admin accepted the ad
     *                          rejected  → admin rejected the ad
     *
     * Keeping them separate means "blocking" an ad and "rejecting" an ad
     * during moderation stay two different concepts, which is what you
     * asked for (status = user-facing, approval_status = admin-only).
     */
    public function up(): void
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])
                  ->default('approved')
                  ->after('status');

            $table->text('rejection_reason')
                  ->nullable()
                  ->after('approval_status');
        });

        // ── BACKFILL ──
        // Ads that are already live (status = active) were obviously
        // already "accepted" in practice — mark them approved so nothing
        // that is currently visible on the site suddenly disappears.
        DB::table('ads')
            ->where('status', 'active')
            ->update(['approval_status' => 'approved']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->dropColumn(['approval_status', 'rejection_reason']);
        });
    }
};
