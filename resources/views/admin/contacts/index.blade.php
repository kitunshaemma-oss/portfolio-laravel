@extends('layouts.admin')

@section('content')
<h2>Messages reçus</h2>

<table class="table table-striped">
    <thead>
        <tr><th>ID</th><th>Nom</th><th>Email</th><th>Date</th><th>Actions</th></tr>
    </thead>
    <tbody>
        @foreach($messages as $message)
            <tr>
                <td>{{ $message->id }}</td>
                <td>{{ $message->name }}</td>
                <td>{{ $message->email }}</td>
                <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    <a href="{{ route('admin.contacts.show', $message) }}" class="btn btn-sm btn-info">Voir</a>
                    <form action="{{ route('admin.contacts.destroy', $message) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
{{ $messages->links() }}
@endsection