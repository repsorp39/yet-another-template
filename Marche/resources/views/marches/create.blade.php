@extends('layouts.app')

@section('title', 'Creer un element')

@section('content')
    <div class="mb-4">
        <h1 class="h2 mb-1">Creer un marché</h1>
        <p class="text-secondary mb-0">Les erreurs de validation et messages du controleur seront affiches automatiquement.</p>
    </div>

    <x-base-form action="{{ route('marches.store') }}" submit-label="Enregistrer">

            {{-- Champ : Nom --}}
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input
                    type="text"
                    class="form-control @error('nom') is-invalid @enderror"
                    id="nom"
                    name="nom"
                    value="{{ old('nom') }}"
                    placeholder="Saisir le nom"
                >
                @error('nom')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="localisation" class="form-label">Localisation</label>
                <input
                    type="text"
                    class="form-control @error('localisation') is-invalid @enderror"
                    id="localisation"
                    name="localisation"
                    value="{{ old('localisation') }}"
                    placeholder="Saisir le localisation"
                >
                @error('localisation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            

    </x-base-form>
@endsection