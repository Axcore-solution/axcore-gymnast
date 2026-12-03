<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Gymnast-owned side table (the core organizations table is not ours to change): how a gym was
        // created, where it is, and which trial reminder emails were already sent.
        Schema::create('org_signups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id')->unique();
            $table->string('source', 20)->default('admin');
            $table->string('country', 2)->nullable();
            $table->string('timezone', 64)->nullable();
            $table->timestamp('trial_reminder_3d_sent_at')->nullable();
            $table->timestamp('trial_reminder_end_sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('org_signups');
    }
};
