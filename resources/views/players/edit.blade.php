<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Player</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Edit Player</h2>
        <a href="{{ route('players.index') }}" class="btn btn-secondary">Back</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('players.update', $player->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text"
                   name="name"
                   id="name"
                   value="{{ old('name', $player->name) }}"
                   class="form-control @error('name') is-invalid @enderror"
                   required>
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">Age</label>
            <input type="number"
                   name="age"
                   id="age"
                   value="{{ old('age', $player->age) }}"
                   class="form-control @error('age') is-invalid @enderror"
                   required>
        </div>

        <div class="mb-3">
            <label for="shirt_number" class="form-label">Shirt Number</label>
            <input type="number"
                   name="shirt_number"
                   id="shirt_number"
                   value="{{ old('shirt_number', $player->shirt_number) }}"
                   class="form-control @error('shirt_number') is-invalid @enderror"
                   required>
        </div>

        <div class="mb-3">
            <label for="matches_played" class="form-label">Matches Played</label>
            <input type="number"
                   name="matches_played"
                   id="matches_played"
                   value="{{ old('matches_played', $player->matches_played) }}"
                   class="form-control @error('matches_played') is-invalid @enderror">
        </div>

        <div class="mb-3">
            <label for="restricted" class="form-label">Status</label>
            <select name="restricted"
                    id="restricted"
                    class="form-select @error('restricted') is-invalid @enderror"
                    required>
                <option value="unrestricted" {{ old('restricted', $player->restricted) === 'unrestricted' ? 'selected' : '' }}>
                    Unrestricted
                </option>
                <option value="restricted" {{ old('restricted', $player->restricted) === 'restricted' ? 'selected' : '' }}>
                    Restricted
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label for="club_id" class="form-label">Club</label>
            <select name="club_id"
                    id="club_id"
                    class="form-select @error('club_id') is-invalid @enderror">
                <option value="">-- No Club --</option>
                @foreach ($clubs as $club)
                    <option value="{{ $club->id }}" {{ old('club_id', $player->club_id) == $club->id ? 'selected' : '' }}>
                        {{ $club->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Player</button>
    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>