<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('raffle_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raffle_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('entry_number')->unique();
            $table->boolean('is_winner')->default(false);
            $table->timestamps();
            
            $table->unique(['raffle_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('raffle_entries');
    }
};
