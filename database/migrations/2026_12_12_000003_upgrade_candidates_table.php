<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The denormalised `votes` counter is replaced by counting ballots,
        // so there is a single source of truth that can never drift.
        Schema::table('candidates', function (Blueprint $table) {
            $table->dropColumn('votes');
            $table->foreignId('election_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->string('party')->nullable()->after('name');
            $table->text('manifesto')->nullable()->after('description');
            $table->string('photo_url')->nullable()->after('manifesto');
        });
    }

    public function down(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->dropConstrainedForeignId('election_id');
            $table->dropColumn(['party', 'manifesto', 'photo_url']);
            $table->integer('votes')->default(0);
        });
    }
};
