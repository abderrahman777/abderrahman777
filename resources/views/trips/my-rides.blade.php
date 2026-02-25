@extends('layouts.app')

@section('content')
<h2 class="mb-3">My Rides</h2>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><strong>Rides I Offer</strong></div>
            <div class="card-body">
                @forelse($myTrips as $trip)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>{{ $trip->from_city }} → {{ $trip->to_city }}</strong>
                                <div class="text-muted small">{{ $trip->departure_time->format('d M Y H:i') }}</div>
                            </div>
                            <span class="badge bg-secondary">{{ strtoupper($trip->status) }}</span>
                        </div>
                        <div class="small mt-2">Seats left: {{ $trip->seats_available }}/{{ $trip->seats_total }} | Price: {{ number_format((float) $trip->price_per_seat, 2) }}</div>
                        <a href="{{ route('trips.show', $trip) }}" class="btn btn-sm btn-outline-primary mt-2">Open</a>
                    </div>
                @empty
                    <p class="text-muted mb-0">You haven't offered any rides yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><strong>Rides I Booked</strong></div>
            <div class="card-body">
                @forelse($myBookings as $booking)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>{{ $booking->trip->from_city }} → {{ $booking->trip->to_city }}</strong>
                                <div class="text-muted small">{{ $booking->trip->departure_time->format('d M Y H:i') }} | Driver: {{ $booking->trip->driver->name }}</div>
                            </div>
                            <span class="badge @if($booking->status === 'accepted') bg-success @elseif($booking->status === 'pending') bg-warning text-dark @else bg-danger @endif">{{ strtoupper($booking->status) }}</span>
                        </div>
                        <div class="small mt-2">Seats requested: {{ $booking->seats }}</div>
                        <a href="{{ route('trips.show', $booking->trip) }}" class="btn btn-sm btn-outline-primary mt-2">Open Trip</a>
                    </div>
                @empty
                    <p class="text-muted mb-0">You haven't booked any rides yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
