@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2>Mes Projets</h2>
    <div class="row">
        @forelse($projects as $project)
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5>{{ $project->title }}</h5>
                        <p>{{ $project->description }}</p>
                    </div>
                    <div class="card-footer text-muted">
                        Créé le {{ $project->created_at->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        @empty
            <p>Aucun projet pour le moment.</p>
        @endforelse
    </div>
</div>
@endsection