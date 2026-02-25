@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="mb-0">Find a ride</h2>
        <small class="text-muted">Search rides from drivers already going your way.</small>
    </div>
    @auth
        <a href="{{ route('trips.create') }}" class="btn btn-primary">+ Offer a Ride</a>
    @endauth
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('trips.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">From</label>
                <input type="text" name="from_city" class="form-control" value="{{ request('from_city') }}" placeholder="Casablanca">
            </div>
            <div class="col-md-3">
                <label class="form-label">To</label>
                <input type="text" name="to_city" class="form-control" value="{{ request('to_city') }}" placeholder="Rabat">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Seats</label>
                <input type="number" min="1" max="4" name="seats" class="form-control" value="{{ request('seats') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">Search</button>
            </div>
        </form>
    </div>
</div>

@if($trips->count())
    <div class="row g-3">
        @foreach($trips as $trip)
            <div class="col-md-6">
                <div class="card trip-card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="mb-1">{{ $trip->from_city }} → {{ $trip->to_city }}</h5>
                                <div class="text-muted small">{{ $trip->departure_time->format('D, d M Y - H:i') }}</div>
                            </div>
                            <span class="badge {{ $trip->status === 'full' ? 'bg-danger' : 'bg-success' }}">{{ strtoupper($trip->status) }}</span>
                        </div>

                        <hr>

                        <p class="mb-2"><strong>Driver:</strong> {{ $trip->driver->name }}</p>
                        <p class="mb-2"><strong>Price/seat:</strong> {{ number_format((float) $trip->price_per_seat, 2) }}</p>
                        <p class="mb-2"><strong>Seats left:</strong> {{ $trip->seats_available }}/{{ $trip->seats_total }}</p>
                        <p class="mb-2"><strong>Detour allowed:</strong> {{ $trip->detour_minutes }} min</p>

                        <div class="mb-3">
                            @if($trip->allow_luggage) <span class="badge bg-secondary">Luggage</span> @endif
                            @if($trip->women_only) <span class="badge bg-warning text-dark">Women only</span> @endif
                            @if(!$trip->smoking_allowed) <span class="badge bg-info text-dark">No smoking</span> @endif
                            @if($trip->pet_allowed) <span class="badge bg-dark">Pets OK</span> @endif
                        </div>

                        <a href="{{ route('trips.show', $trip) }}" class="btn btn-outline-primary w-100">View details</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">{{ $trips->links() }}</div>
@else
    <div class="alert alert-info">No rides found. Try a different route/date.</div>
@endif
@endsection
