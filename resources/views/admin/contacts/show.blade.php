@extends('layouts.admin')

@section('content')
<h2>Détail du Message</h2>
<div class="card">
    <div class="card-body">
        <h5>De : {{ $contact->name }}</h5>
        <p><strong>Email :</strong> {{ $contact->email }}</p>
        <p>{{ $contact->message }}</p>
        <p class="text-muted">Reçu le {{ $contact->created_at->format('d/m/Y à H:i') }}</p>
    </div>
</div>

<form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="mt-3" style="display:inline;">
    @csrf @method('DELETE')
    <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</button>
</form>
<a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary mt-3">Retour</a>
@endsection