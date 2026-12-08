<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $player->name }} - Player Details</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Player Details</h2>
        <div>
            <a href="{{ route('players.edit', $player->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('players.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <p class="mb-2"><strong>ID:</strong> {{ $player->id }}</p>
            <p class="mb-2"><strong>Name:</strong> {{ $player->name }}</p>
            <p class="mb-2"><strong>Age:</strong> {{ $player->age }}</p>
            <p class="mb-2"><strong>Shirt Number:</strong> {{ $player->shirt_number }}</p>
            <p class="mb-2"><strong>Matches Played:</strong> {{ $player->matches_played }}</p>
            <p class="mb-2">
                <strong>Status:</strong>
                @if ($player->restricted === 'restricted')
                    <span class="badge bg-danger">Restricted</span>
                @else
                    <span class="badge bg-success">Unrestricted</span>
                @endif
            </p>
            <p class="mb-0"><strong>Club:</strong> {{ $player->club?->name ?? '-' }}</p>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>