<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Matches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Matches</h2>
        <a href="{{ route('matches.create') }}" class="btn btn-primary">Add Match</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr><th>Id</th><th>Home Team</th><th>Away Team</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($matches as $match)
                    <tr>
                        <td>{{ $match->id }}</td>
                        <td>{{ $match->homeTeam?->name ?? '-' }}</td>
                        <td>{{ $match->awayTeam?->name ?? '-' }}</td>
                        <td>{{ $match->date->format('Y-m-d H:i') }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('matches.show', $match) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('matches.edit', $match) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('matches.destroy', $match) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">No matches found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
