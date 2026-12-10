<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('activite_id')->constrained('activites')->restrictOnDelete();
            $table->dateTime('date_reservation')->useCurrent();
            $table->timestamps();

            // Un utilisateur ne peut reserver qu'une seule fois le meme cours.
            $table->unique(['user_id', 'activite_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
