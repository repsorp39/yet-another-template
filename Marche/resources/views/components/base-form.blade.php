@props([
    'action',
    'method' => 'POST',
    'submitLabel' => 'Enregistrer',
])

@php $httpMethod = strtoupper($method); @endphp

<form method="POST" action="{{ $action }}" novalidate>
    @csrf
    @if (! in_array($httpMethod, ['GET', 'POST']))
        @method($httpMethod)
    @endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                {{ $slot }}
            </div>
        </div>
    </div>


</div>

<div class="d-flex gap-2 mt-4 flex-wrap">
    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('bases.index') }}" class="btn btn-outline-secondary">Retour a la liste</a>
</div>

</form>