@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="mb-1">{{ $trip->from_city }} → {{ $trip->to_city }}</h3>
                        <div class="text-muted">{{ $trip->departure_time->format('D, d M Y - H:i') }}</div>
                    </div>
                    <span class="badge {{ $trip->status === 'full' ? 'bg-danger' : 'bg-success' }} align-self-start">{{ strtoupper($trip->status) }}</span>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6 mb-2"><strong>Driver:</strong> {{ $trip->driver->name }}</div>
                    <div class="col-md-6 mb-2"><strong>Price/seat:</strong> {{ number_format((float) $trip->price_per_seat, 2) }}</div>
                    <div class="col-md-6 mb-2"><strong>Seats:</strong> {{ $trip->seats_available }}/{{ $trip->seats_total }} available</div>
                    <div class="col-md-6 mb-2"><strong>Detour:</strong> {{ $trip->detour_minutes }} min max</div>
                    @if($trip->distance_km)
                        <div class="col-md-6 mb-2"><strong>Distance:</strong> {{ $trip->distance_km }} km</div>
                    @endif
                    <div class="col-md-6 mb-2"><strong>Tolls/Parking:</strong> {{ number_format((float) $trip->toll_cost, 2) }}</div>
                </div>
                <div class="mt-2">
                    @if($trip->allow_luggage) <span class="badge bg-secondary">Luggage</span> @endif
                    @if($trip->women_only) <span class="badge bg-warning text-dark">Women only</span> @endif
                    @if(!$trip->smoking_allowed) <span class="badge bg-info text-dark">No smoking</span> @endif
                    @if($trip->pet_allowed) <span class="badge bg-dark">Pets OK</span> @endif
                </div>
                @if($trip->notes)
                    <hr>
                    <p class="mb-0"><strong>Notes:</strong><br>{{ $trip->notes }}</p>
                @endif
            </div>
        </div>

        @if($isOwner)
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h5>Pending requests</h5>
                    @if($trip->pendingBookings->count())
                        @foreach($trip->pendingBookings as $booking)
                            <div class="border rounded p-3 mb-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $booking->user->name }}</strong>
                                        <div class="text-muted small">
                                            Seats: {{ $booking->seats }}
                                            @if($booking->pickup_note) | Pickup: {{ $booking->pickup_note }} @endif
                                            @if($booking->dropoff_note) | Drop: {{ $booking->dropoff_note }} @endif
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <form method="POST" action="{{ route('bookings.status', $booking) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="accepted"><button class="btn btn-sm btn-success">Accept</button></form>
                                        <form method="POST" action="{{ route('bookings.status', $booking) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="btn btn-sm btn-outline-danger">Reject</button></form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted mb-0">No pending requests yet.</p>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h5>Accepted passengers</h5>
                    @php $accepted = $trip->bookings->where('status', 'accepted'); @endphp
                    @if($accepted->count())
                        <ul class="list-group">
                            @foreach($accepted as $booking)
                                <li class="list-group-item d-flex justify-content-between"><span>{{ $booking->user->name }}</span><span class="text-muted">Seats: {{ $booking->seats }}</span></li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted mb-0">No accepted passengers yet.</p>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        @auth
            @if(!$isOwner)
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Request a seat</h5>
                        @if($myBooking)
                            <div class="alert alert-info mb-0">You already requested/booked this trip.<br>Status: <strong>{{ strtoupper($myBooking->status) }}</strong></div>
                        @elseif($trip->status !== 'open' || $trip->seats_available < 1)
                            <div class="alert alert-warning mb-0">This ride is full/unavailable.</div>
                        @else
                            <form method="POST" action="{{ route('bookings.store', $trip) }}">
                                @csrf
                                <div class="mb-3"><label class="form-label">Seats</label><input type="number" name="seats" min="1" max="{{ min(4, $trip->seats_available) }}" value="1" class="form-control" required></div>
                                <div class="mb-3"><label class="form-label">Pickup note (optional)</label><input type="text" name="pickup_note" class="form-control" placeholder="Example: Near station gate"></div>
                                <div class="mb-3"><label class="form-label">Dropoff note (optional)</label><input type="text" name="dropoff_note" class="form-control" placeholder="Example: Main avenue"></div>
                                <button class="btn btn-primary w-100">Send Request</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        @else
            <div class="card shadow-sm"><div class="card-body"><h5>Want to join this ride?</h5><p class="text-muted">Login or create an account to request a seat.</p><div class="d-grid gap-2"><a href="{{ route('login') }}" class="btn btn-primary">Login</a><a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a></div></div></div>
        @endauth
    </div>
</div>
@endsection
