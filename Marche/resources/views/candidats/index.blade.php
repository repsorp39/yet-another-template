@extends('layouts.app')

@section('title', 'Liste des candidats')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Liste des candidats</h1>
            <p class="text-secondary mb-0">Tableau principal et cadres de synthese pour reutiliser rapidement ce template.
            </p>
        </div>
        <a href="{{ route('candidat.create') }}" class="btn btn-primary">Nouveau candidat</a>

    </div>



    <div class="card border-0 shadow-sm">
        <div class="card-header">
            <form method="GET" action="{{ route('candidat.index') }}">
                @csrf
                <div class="mb-0">
                    <label for="codefil" class="form-label">Filiere</label>
                    <select class="form-select @error('codefil') is-invalid @enderror" id="codefil" name="codefil">
                        <option value="">Selectionner une filière</option>
                        @foreach ($filieres as $filiere)
                            <option {{ request('codefil') === "$filiere->codefil" ? 'selected' : '' }}
                                value="{{ $filiere->codefil }}">
                                {{ $filiere->codefil }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex mt-1 align-items-center">
                    <label for="">Envoyer</label>
                    <button class="btn btn-outline-primary btn-sm mx-5" type="submit">OK</button>
                </div>
            </form>
        </div>

        @if (request('codefil'))
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Sexe</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($candidats as $candidat)
                                <tr>
                                    <td class="fw-semibold">{{ $candidat->nom }}</td>
                                    <td class="fw-semibold">{{ $candidat->prenom }}</td>
                                    <td class="fw-semibold">{{ $candidat->sexe }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-secondary mb-3">Aucun element n'est disponible pour le moment.
                                        </div>
                                        <a href="{{ route('candidat.create') }}" class="btn btn-primary btn-sm">Creer le
                                            premier
                                            element</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <p class="p-5">Indiquez la filière svp</p>
        @endif

    </div>
@endsection
