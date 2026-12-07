<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Club Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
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
</body>
</html>