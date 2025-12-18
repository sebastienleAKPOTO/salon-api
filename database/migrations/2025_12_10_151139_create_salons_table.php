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
        Schema::create('salons', function (Blueprint $table) {
            $table->id();
            $table->string("nom");
            $table->string("adresse");
            $table->string("telephone");
            $table->string("email");
            $table->text("description");
            $table->time("horaire_ouverture");
            $table->time("horaire_fermeture");
            $table->time("photo")->nullable();
            $table->boolean("actif")->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salons');
    }
};
