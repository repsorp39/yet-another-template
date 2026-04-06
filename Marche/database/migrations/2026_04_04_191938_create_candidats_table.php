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
        Schema::create('candidats', function (Blueprint $table) {
            $table->id("id_cand");
            $table->string("nom");
            $table->string("prenom");
            $table->date("datenais");
            $table->string("ville");
            $table->enum("sexe", ["M", "F"]);
            $table->string("codefil");
            $table->foreign("codefil")->references("codefil")->on("filieres");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidats');
    }
};
