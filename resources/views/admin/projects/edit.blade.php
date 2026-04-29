@extends('layouts.admin')

@section('content')
<h2>Modifier le Projet</h2>
<form action="{{ route('admin.projects.update', $project) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Titre</label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $project->title) }}" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $project->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <button type="submit" class="btn btn-success">Mettre à jour</button>
    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection