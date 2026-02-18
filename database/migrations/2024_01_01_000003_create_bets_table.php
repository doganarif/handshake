<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creator_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('opponent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('conditions');
            $table->string('amount');
            $table->string('referee_name');
            $table->string('opponent_email');
            $table->timestamp('expires_at')->nullable();
            $table->enum('status', ['pending', 'active', 'disputed', 'settled', 'expired'])->default('pending');
            $table->string('integrity_hash')->nullable();
            $table->foreignId('winner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_draw')->default(false);
            $table->timestamp('settled_at')->nullable();
            $table->string('settled_by')->nullable();
            $table->text('settlement_notes')->nullable();
            $table->boolean('creator_called')->default(false);
            $table->boolean('opponent_called')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bets');
    }
};
