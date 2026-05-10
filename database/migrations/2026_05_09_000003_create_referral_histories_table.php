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
        Schema::create('referral_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('members')->onDelete('cascade');
            $table->foreignId('referred_member_id')->constrained('members')->onDelete('cascade');
            $table->timestamp('referred_at');
            $table->timestamps();

            $table->unique(['referrer_id', 'referred_member_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referral_histories');
    }
};
