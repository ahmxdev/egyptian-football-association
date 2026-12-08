@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ isset($match) ? route('matches.update', $match) : route('matches.store') }}" method="POST">
    @csrf
    @if (isset($match))
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="home_team_id" class="form-label">Home Team</label>
        <select name="home_team_id" id="home_team_id" class="form-select @error('home_team_id') is-invalid @enderror" required>
            <option value="">-- Select Home Team --</option>
            @foreach ($clubs as $club)
                <option value="{{ $club->id }}" {{ old('home_team_id', $match->home_team_id ?? '') == $club->id ? 'selected' : '' }}>{{ $club->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="away_team_id" class="form-label">Away Team</label>
        <select name="away_team_id" id="away_team_id" class="form-select @error('away_team_id') is-invalid @enderror" required>
            <option value="">-- Select Away Team --</option>
            @foreach ($clubs as $club)
                <option value="{{ $club->id }}" {{ old('away_team_id', $match->away_team_id ?? '') == $club->id ? 'selected' : '' }}>{{ $club->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="date" class="form-label">Match Date and Time</label>
        <input type="datetime-local" name="date" id="date" value="{{ old('date', isset($match) ? $match->date->format('Y-m-d\TH:i') : '') }}" class="form-control @error('date') is-invalid @enderror" required>
    </div>

    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
</form>
