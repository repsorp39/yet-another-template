<?php

namespace Database\Seeders;

use App\Models\Candidat;
use App\Models\Filiere;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //filieres
        Filiere::create([
            "codefil" => "AGE",
            "nom" => "Administration et gestion des entreprises",
        ]);

        Filiere::create([
            "codefil" => "AGRO",
            "nom" => "Agronomie",
        ]);

        Filiere::create([
            "codefil" => "RIT",
            "nom" => "Réseaux Informatiques et Télécommunications",
        ]);
        Filiere::create([
            "codefil" => "SIL",
            "nom" => "Systèmes Informatiques et Logiciels",
        ]);


        //candidats

        Candidat::create([
            "nom" => "ADIMI",
            "prenom" => "Jean",
            "datenais" => "1997-02-02",
            "ville" => "Cotonou",
            "sexe" => "M",
            "codefil" => "AGE",
        ]);
    }
}
