<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('MB_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('MB_users')->onDelete('cascade');
            $table->foreignId('event_id')->constrained('MB_events')->onDelete('cascade');
            $table->enum('status', ['confirmed', 'cancelled'])->default('confirmed');
            $table->timestamps();

            // Un utilisateur ne peut s'inscrire qu'une seule fois à un événement
            $table->unique(['user_id', 'event_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('MB_registrations');
    }
};