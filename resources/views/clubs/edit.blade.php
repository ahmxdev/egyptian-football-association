@extends('layouts.app')

@section('title', 'Clubs | Egyptian Football Association')

@section('content')
<div class="container-fluid p-0">
    <h2 class="mb-4">Edit Club</h2>
    <form action="{{ route('clubs.update', $club) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $club->name) }}" required maxlength="100">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Update Club</button>
        <a href="{{ route('clubs.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
