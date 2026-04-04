@extends('layouts.app')

@section('title', 'Detail de l\'element')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Detail de l'element</h1>
        <p class="text-secondary mb-0">Vue detaillee avec les informations principales et les actions rapides.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('marches.index') }}" class="btn btn-primary">Retour a la liste</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-4">
                <h2 class="h4 mb-4">{{ $marche->nom }}</h2>

                <div class="mb-3">
                    <div class="text-secondary small text-uppercase fw-semibold mb-1">Localisation</div>
                    <p class="mb-0">{{ $marche->localisation }}</p>
                </div>


            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nom</th>
                            <th>Prenom</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($marche->vendeurs as $vendeur)
                        <tr>
                            <td>{{ $vendeur->id }}</td>
                            <td class="fw-semibold">{{ $vendeur->nom }}</td>
                            <td class="fw-semibold">{{ $vendeur->prenom }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-secondary mb-3">Aucun vendeur n'est disponible pour le moment.</div>
                                <a href="{{ route('vendeurs.create') }}" class="btn btn-primary btn-sm">Creer le vendeur</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endsection