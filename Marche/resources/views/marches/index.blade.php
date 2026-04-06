@extends('layouts.app')

@section('title', 'Liste des marches')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Liste des marches</h1>
            <p class="text-secondary mb-0">Tableau principal et cadres de synthese pour reutiliser rapidement ce template.
            </p>
        </div>
        <a href="{{ route('marches.create') }}" class="btn btn-primary">Nouveau marché</a>
        <a href="{{ route('vendeurs.create') }}" class="btn btn-primary btn-sm">Creer le vendeur</a>

    </div>



    <div class="card border-0 shadow-sm">
        <div class="card-header">
            <form class="d-flex" method="post" action="{{ route('marches.recherche') }}">
                @csrf
                <input class="form-control me-1" name="recherche" placeholder="rechercher" required type="text">
                <button class="btn btn-primary" type="submit">Rechercher</button>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nom</th>
                            <th>Localisation</th>
                            <th>Nb Vendeur</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($marches as $marche)
                            <tr>
                                <td>{{ $marche->id }}</td>
                                <td class="fw-semibold">{{ $marche->nom }}</td>
                                <td class="fw-semibold">{{ $marche->localisation }}</td>
                                <td class="fw-semibold">{{ count($marche->vendeurs) }}</td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                                        <a href="{{ route('marches.show', $marche) }}"
                                            class="btn btn-sm btn-outline-primary">Voir</a>

                                        <a onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')"
                                            href="{{ route('marches.delete', $marche) }}"
                                            class="btn btn-sm btn-outline-danger">Supprimer</a>

                                        <a href="{{ route('marches.editForm', $marche) }}"
                                            class="btn btn-sm btn-outline-success">Éditer</a>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-secondary mb-3">Aucun element n'est disponible pour le moment.</div>
                                    <a href="{{ route('marches.create') }}" class="btn btn-primary btn-sm">Creer le premier
                                        element</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
