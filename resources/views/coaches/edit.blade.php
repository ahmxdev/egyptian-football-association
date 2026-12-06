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
الصفا
<td>
    <a href="{{ route('coaches.show', $coach->id) }}">
        {{ $coach->name }}
    </a>
</td>
الصفا
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Coach</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2 class="mb-4">Edit Coach</h2>

    <form action="{{ route('coaches.update', $coach->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control"
                   value="{{ $coach->name }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control"
                   value="{{ $coach->age }}">
        </div>

        <button type="submit" class="btn btn-primary">Update Coach</button>

        <a href="{{ route('coaches.index') }}" class="btn btn-secondary">Back</a>

    </form>

</div>

</body>
</html>