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
        Schema::create('coiffeurs', function (Blueprint $table) {
            $table->id();
            $table->integer("user_id");
            $table->integer("salon_id");
            $table->string("specialite");
            $table->string("annees_experience");
            $table->string("bio");
            $table->enum('statut',["admin","client","coiffeur"])->default("coiffeur");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coiffeurs');
    }
};
