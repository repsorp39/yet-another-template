@extends('layouts.app')

@section('title', 'Ajouter un element')

@section('content')
    <div class="mb-4">
        <h1 class="h2 mb-1">Vos coordonnées</h1>
        <p class="text-secondary mb-0">Les erreurs de validation et messages du controleur seront affiches automatiquement.
        </p>
    </div>

    <x-base-form action="{{ route('candidat.store') }}" submit-label="Enregistrer">

        {{-- Champ : Nom --}}
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control @error('nom') is-invalid @enderror" id="nom" name="nom"
                value="{{ old('nom') }}" placeholder="Saisir le nom">
            @error('nom')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" class="form-control @error('prenom') is-invalid @enderror" id="prenom" name="prenom"
                value="{{ old('prenom') }}" placeholder="Saisir le prenom">
            @error('prenom')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <div class="mb-3">
            <label for="datenais" class="form-label">Date de naissance </label>
            <input type="date" class="form-control @error('datenais') is-invalid @enderror" id="datenais"
                name="datenais" value="{{ old('datenais') }}" placeholder="Saisir la date de naissance">
            @error('datenais')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <div class="mb-3">
            <label for="ville" class="form-label">Ville </label>
            <input type="text" class="form-control @error('ville') is-invalid @enderror" id="ville" name="ville"
                value="{{ old('ville') }}" placeholder="Saisir la ville">
            @error('ville')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="sexe" class="form-label">Sexe </label>
                <select name="sexe" id="sexe">
                    <option value="">Choisir le sexe</option>
                    <option value="M">Masculin</option>
                    <option value="F">Féminin</option>
                </select>
            @error('sexe')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <div class="mb-0">
            <label for="codefil" class="form-label">Filiere</label>
            <select class="form-select @error('codefil') is-invalid @enderror" id="codefil" name="codefil">
                <option value="">Selectionner une filière</option>
                @foreach ($filieres as $filiere)
                    <option value="{{ $filiere->codefil }}">
                        {{ $filiere->codefil }}
                    </option>
                @endforeach
            </select>
            @error('codefil')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    </x-base-form>
@endsection
