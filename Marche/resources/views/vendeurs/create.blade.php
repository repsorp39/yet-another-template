@extends('layouts.app')

@section('title', 'Creer un element')

@section('content')
<div class="mb-4">
    <h1 class="h2 mb-1">Creer un vendeur</h1>
    <p class="text-secondary mb-0">Les erreurs de validation et messages du controleur seront affiches automatiquement.</p>
</div>

<x-base-form action="{{ route('vendeurs.store') }}" submit-label="Enregistrer">

    {{-- Champ : Nom --}}
    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input
            type="text"
            class="form-control @error('nom') is-invalid @enderror"
            id="nom"
            name="nom"
            value="{{ old('nom') }}"
            placeholder="Saisir le nom">
        @error('nom')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Champ : Prenom --}}
    <div class="mb-3">
        <label for="prenom" class="form-label">Prenom</label>
        <input
            type="text"
            class="form-control @error('prenom') is-invalid @enderror"
            id="prenom"
            name="prenom"
            value="{{ old('prenom') }}"
            placeholder="Saisir le prenom">
        @error('prenom')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Champ : Marche associe --}}
    <div class="mb-0">
        <label for="marche_id" class="form-label">Marche associe</label>
        <select class="form-select @error('marche_id') is-invalid @enderror" id="marche_id" name="marche_id">
            <option value="">Selectionner un Marché</option>
            @foreach ($marches as $marche)
            <option   value="{{ $marche->id }}" >
                {{ $marche->nom }}  
            </option>
            @endforeach
        </select>
        @error('marche_id')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</x-base-form>
@endsection