@extends('layouts.app')

@section('title', 'Clubs | Egyptian Football Association')

@section('content')
<div class="container-fluid p-0">
    <h2 class="mb-4">Club Details</h2>
    <div class="mb-3">
        <strong>ID:</strong> {{ $club->id }}
    </div>
    <div class="mb-3">
        <strong>Name:</strong> {{ $club->name }}
    </div>
    <div class="mb-3">
        <strong>Coach:</strong> {{ $club->coach?->name ?? 'No Coach Assigned' }}
    </div>
    <a href="{{ route('clubs.edit', $club) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('clubs.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
