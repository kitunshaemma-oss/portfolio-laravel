@extends('layouts.admin')

@section('content')
<h2>{{ $project->title }}</h2>
<p>{{ $project->description }}</p>
<p class="text-muted">Créé le {{ $project->created_at->format('d/m/Y') }}</p>

<a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-warning">Modifier</a>

<form action="{{ route('admin.projects.destroy', $project) }}" method="POST" style="display:inline;">
    @csrf @method('DELETE')
    <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</button>
</form>

<a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Retour</a>
@endsection