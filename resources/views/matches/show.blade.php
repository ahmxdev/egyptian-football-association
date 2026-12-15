<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Match Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Match Details</h2>
        <div>
            <a href="{{ route('matches.edit', $match) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('matches.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
    <div class="card"><div class="card-body">
        <p><strong>ID:</strong> {{ $match->id }}</p>
        <p><strong>Home Team:</strong> {{ $match->homeTeam?->name ?? '-' }}</p>
        <p><strong>Away Team:</strong> {{ $match->awayTeam?->name ?? '-' }}</p>
        <p class="mb-0"><strong>Date:</strong> {{ $match->date->format('Y-m-d H:i') }}</p>
    </div></div>
</div>
</body>
</html>
