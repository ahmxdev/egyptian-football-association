@extends('layouts.app')

@section('title', 'Coaches | Egyptian Football Association')

@section('content')
<div class="container-fluid p-0">



    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Coaches</h2>
        <a href="{{ route('coaches.create') }}" class="btn btn-primary">Add Coach</a>
    </div>

      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle">

            <thead class="table-dark">
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Club</th>
                    <th>CV</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($coaches as $coach)
                    <tr>
                        <td>{{ $coach->id }}</td>
                        <td>
                            <a href="{{ route('coaches.show', $coach->id) }}">
                                {{ $coach->name }}
                            </a>
                        </td>
                        <td>{{ $coach->age }}</td>
                        <td>{{ $coach->club?->name ?? '-' }}</td>
                        <td>
                            @if ($coach->cv)
                                <a href="{{ asset('storage/' . $coach->cv) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-info">
                                    View CV
                                </a>
                            @else
                                <span class="text-muted">No CV</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('coaches.edit', $coach->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('coaches.destroy', $coach->id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            No coaches found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>
@endsection
