@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2>Compétences</h2>
    <div class="row">
        @foreach($skills as $skill)
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>{{ $skill }}</h5>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection