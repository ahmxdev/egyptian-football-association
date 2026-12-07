<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clubs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Clubs</h2>
        <a href="{{ route('clubs.create') }}" class="btn btn-primary">Add Club</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Coach</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($clubs as $club)
                <tr>
                    <td>{{ $club->id }}</td>
                    <td>{{ $club->name }}</td>
                    <td>{{ $club->coach?->name ?? 'No Coach Assigned' }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('clubs.show', $club) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('clubs.edit', $club) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('clubs.destroy', $club) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this club?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">No clubs found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>