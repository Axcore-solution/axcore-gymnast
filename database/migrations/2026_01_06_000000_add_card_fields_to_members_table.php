<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->unsignedInteger('member_no')->nullable()->after('organization_id');
            $table->string('card_token', 40)->nullable()->unique()->after('member_no');
        });

        // Backfill existing members: per-gym numbering in enrollment order, plus a QR token.
        $counters = [];
        foreach (DB::table('members')->orderBy('id')->get(['id', 'organization_id']) as $row) {
            $counters[$row->organization_id] = ($counters[$row->organization_id] ?? 0) + 1;
            DB::table('members')->where('id', $row->id)->update([
                'member_no' => $counters[$row->organization_id],
                'card_token' => Str::random(24),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropUnique(['card_token']);
            $table->dropColumn(['member_no', 'card_token']);
        });
    }
};
