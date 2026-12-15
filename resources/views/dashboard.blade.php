@extends('layouts.app')

@section('title', 'Dashboard | Egyptian Football Association')

@section('content')
    <div class="page-heading">
        <h1>Dashboard</h1>
        <p>Welcome to your football association workspace.</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-md-4">
            <a href="{{ route('clubs.index') }}" class="text-decoration-none">
                <div class="content-card h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-secondary fw-semibold mb-2">Clubs</div>
                            <div class="display-6 fw-bold text-dark">{{ $clubCount }}</div>
                        </div>
                        <span class="rounded-3 bg-success-subtle text-success p-3 fs-4" aria-hidden="true">◉</span>
                    </div>
                    <div class="small text-success mt-3">Manage clubs <span aria-hidden="true">→</span></div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-4">
            <a href="{{ route('players.index') }}" class="text-decoration-none">
                <div class="content-card h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-secondary fw-semibold mb-2">Players</div>
                            <div class="display-6 fw-bold text-dark">{{ $playerCount }}</div>
                        </div>
                        <span class="rounded-3 bg-primary-subtle text-primary p-3 fs-4" aria-hidden="true">♟</span>
                    </div>
                    <div class="small text-primary mt-3">Manage players <span aria-hidden="true">→</span></div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-4">
            <a href="{{ route('coaches.index') }}" class="text-decoration-none">
                <div class="content-card h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-secondary fw-semibold mb-2">Coaches</div>
                            <div class="display-6 fw-bold text-dark">{{ $coachCount }}</div>
                        </div>
                        <span class="rounded-3 bg-warning-subtle text-warning p-3 fs-4" aria-hidden="true">▣</span>
                    </div>
                    <div class="small text-warning mt-3">Manage coaches <span aria-hidden="true">→</span></div>
                </div>
            </a>
        </div>
    </div>
@endsection
