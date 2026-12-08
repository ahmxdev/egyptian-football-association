<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Players</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Players</h2>
        <a href="{{ route('players.create') }}" class="btn btn-primary">Add Player</a>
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
                    <th>Shirt</th>
                    <th>Matches</th>
                    <th>Status</th>
                    <th>Club</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($players as $player)
                    <tr>
                        <td>{{ $player->id }}</td>
                        <td>
                            <a href="{{ route('players.show', $player->id) }}">
                                {{ $player->name }}
                            </a>
                        </td>
                        <td>{{ $player->age }}</td>
                        <td>{{ $player->shirt_number }}</td>
                        <td>{{ $player->matches_played }}</td>
                        <td>
                            @if ($player->restricted === 'restricted')
                                <span class="badge bg-danger">Restricted</span>
                            @else
                                <span class="badge bg-success">Unrestricted</span>
                            @endif
                        </td>
                        <td>{{ $player->club?->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('players.edit', $player->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('players.destroy', $player->id) }}"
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
                        <td colspan="8" class="text-center">
                            No players found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>