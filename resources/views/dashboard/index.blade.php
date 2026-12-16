@extends('layouts.app')

@section('title', 'Dashboard - Football Association')

@section('content')
    <div class="page-heading">
        <h1>Dashboard</h1>
        <p>Welcome to your football association workspace.</p>
    </div>

    <div class="row g-4">
        <div class="col-sm-6 col-xl-3">
            <div class="content-card h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="text-secondary small mb-1">Clubs</div>
                    <div class="fs-2 fw-bold mb-2" style="color: var(--navy);">{{ $clubCount ?? 0 }}</div>
                </div>
                <a href="{{ route('clubs.index') }}" class="text-decoration-none fw-medium" style="color: var(--navy);">
                    Manage clubs &rarr;
                </a>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="content-card h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="text-secondary small mb-1">Players</div>
                    <div class="fs-2 fw-bold mb-2" style="color: var(--navy);">{{ $playerCount ?? 0 }}</div>
                </div>
                <a href="{{ route('players.index') }}" class="text-decoration-none fw-medium" style="color: var(--navy);">
                    Manage players &rarr;
                </a>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="content-card h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="text-secondary small mb-1">Coaches</div>
                    <div class="fs-2 fw-bold mb-2" style="color: var(--navy);">{{ $coachCount ?? 0 }}</div>
                </div>
                <a href="{{ route('coaches.index') }}" class="text-decoration-none fw-medium" style="color: var(--navy);">
                    Manage coaches &rarr;
                </a>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="content-card h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="text-secondary small mb-1">Matches</div>
                    <div class="fs-2 fw-bold mb-2" style="color: var(--navy);">{{ $matchCount ?? 0 }}</div>
                </div>
                <a href="{{ route('matches.index') }}" class="text-decoration-none fw-medium" style="color: var(--navy);">
                    Manage matches &rarr;
                </a>
            </div>
        </div>
        
    </div>
@endsection