<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('votes'); // old design linked user -> candidate (no ballot secrecy)

        // WHO voted (never WHAT they voted for).
        Schema::create('voter_participations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('election_id')->constrained()->cascadeOnDelete();
            $table->date('voted_on');
            $table->timestamps();

            // DB-level guarantee: one vote per voter per election, even under concurrency.
            $table->unique(['user_id', 'election_id']);
        });

        // WHAT was voted for (never WHO voted). Deliberately no user_id and no
        // second-precision timestamp, so the two tables cannot be joined or correlated.
        Schema::create('ballots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained()->cascadeOnDelete();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->string('receipt_code', 32)->unique();
            $table->date('cast_on');
            $table->index(['election_id', 'candidate_id']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 64)->index();
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('meta')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('ballots');
        Schema::dropIfExists('voter_participations');
    }
};
