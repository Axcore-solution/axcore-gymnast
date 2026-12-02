<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('price_cents');
            $table->unsignedInteger('duration_months')->default(1); // 1 = monthly, 3/6/12 = fixed term
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->unsignedInteger('pay_cents');
            $table->string('pay_frequency')->default('monthly'); // monthly|weekly
            $table->date('hired_on');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->date('joined_on');
            $table->date('package_starts_on');
            $table->date('package_ends_on')->nullable(); // null = open-ended monthly
            $table->date('next_due_on');
            $table->string('status')->default('active'); // active|cancelled
            $table->timestamp('waiver_signed_at')->nullable();
            $table->string('waiver_signature_path')->nullable();
            $table->timestamps();

            $table->index(['organization_id', 'status']);
            $table->index(['organization_id', 'next_due_on']);
            $table->index(['organization_id', 'package_ends_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
        Schema::dropIfExists('instructors');
        Schema::dropIfExists('packages');
    }
};
