<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coach Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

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

</body>
</html>