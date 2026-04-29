@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestion des Projets</h2>
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">+ Ajouter</a>
</div>

<table class="table table-striped">
    <thead>
        <tr><th>ID</th><th>Titre</th><th>Date</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @foreach($projects as $project)
            <tr>
                <td>{{ $project->id }}</td>
                <td>{{ $project->title }}</td>
                <td>{{ $project->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-sm btn-info">Voir</a>
                    <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
{{ $projects->links() }}
@endsection