@extends('layouts.app')

@section('title', 'Coaches | Egyptian Football Association')

@section('content')
<div class="container-fluid p-0">

    <h2 class="mb-4">Coach Details</h2>

    <div class="card">
        <div class="card-body">

            <h5 class="card-title">{{ $coach->name }}</h5>

            <p class="card-text">
                <strong>ID:</strong> {{ $coach->id }}
            </p>

            <p class="card-text">
                <strong>Age:</strong> {{ $coach->age }}
            </p>

            <a href="{{ route('coaches.index') }}" class="btn btn-secondary">
                Back
            </a>

        </div>
    </div>

</div>
@endsection
