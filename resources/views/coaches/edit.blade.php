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

    <form action="{{ route('coaches.update', $coach->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $coach->name) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control"
                   value="{{ old('age', $coach->age) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Club</label>
            <select name="club_id" class="form-select">
                <option value="">Choose Club</option>
                @foreach ($clubs as $club)
                    <option value="{{ $club->id }}" {{ old('club_id', $coach->club_id) == $club->id ? 'selected' : '' }}>
                        {{ $club->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">CV</label>
            <input type="file" name="cv" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update Coach</button>

        <a href="{{ route('coaches.index') }}" class="btn btn-secondary">Back</a>

    </form>

</div>

</body>
</html>