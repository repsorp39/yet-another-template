@extends('layouts.app')


@section('content')
    <form action="{{ route('files.uploader') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="file" class="form-label">Fichier (optionnel)</label>
            <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file"
                accept=".pdf,.jpg,.png">
            @error('file')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button class="btn btn-sm btn-success">Enrégistrer</button>
    </form>
@endsection
