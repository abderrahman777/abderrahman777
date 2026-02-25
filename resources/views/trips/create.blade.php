@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-3">Offer a Ride</h3>
                <p class="text-muted">Post a trip you're already making so others can join and split costs.</p>

                <form method="POST" action="{{ route('trips.store') }}" id="tripForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">From city</label>
                            <input type="text" name="from_city" class="form-control" value="{{ old('from_city') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">To city</label>
                            <input type="text" name="to_city" class="form-control" value="{{ old('to_city') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Departure time</label>
                            <input type="datetime-local" name="departure_time" class="form-control" value="{{ old('departure_time') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Seats</label>
                            <input type="number" min="1" max="8" name="seats_total" id="seats_total" class="form-control" value="{{ old('seats_total', 3) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Detour (minutes)</label>
                            <input type="number" min="0" max="60" name="detour_minutes" class="form-control" value="{{ old('detour_minutes', 10) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Distance (km) - optional</label>
                            <input type="number" min="1" name="distance_km" id="distance_km" class="form-control" value="{{ old('distance_km') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tolls/parking cost</label>
                            <input type="number" step="0.01" min="0" name="toll_cost" id="toll_cost" class="form-control" value="{{ old('toll_cost', 0) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Price per seat</label>
                            <input type="number" step="0.01" min="0" name="price_per_seat" id="price_per_seat" class="form-control" value="{{ old('price_per_seat') }}" required>
                            <small class="text-muted" id="price_hint">Tip: fill distance + tolls to get a suggested price.</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Ride preferences</label>
                            <div class="row">
                                <div class="col-md-3"><div class="form-check"><input class="form-check-input" type="checkbox" name="allow_luggage" id="allow_luggage" value="1" {{ old('allow_luggage', true) ? 'checked' : '' }}><label class="form-check-label" for="allow_luggage">Luggage allowed</label></div></div>
                                <div class="col-md-3"><div class="form-check"><input class="form-check-input" type="checkbox" name="women_only" id="women_only" value="1" {{ old('women_only') ? 'checked' : '' }}><label class="form-check-label" for="women_only">Women only</label></div></div>
                                <div class="col-md-3"><div class="form-check"><input class="form-check-input" type="checkbox" name="smoking_allowed" id="smoking_allowed" value="1" {{ old('smoking_allowed') ? 'checked' : '' }}><label class="form-check-label" for="smoking_allowed">Smoking allowed</label></div></div>
                                <div class="col-md-3"><div class="form-check"><input class="form-check-input" type="checkbox" name="pet_allowed" id="pet_allowed" value="1" {{ old('pet_allowed') ? 'checked' : '' }}><label class="form-check-label" for="pet_allowed">Pets allowed</label></div></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes (pickup point, car color, etc.)</label>
                            <textarea name="notes" class="form-control" rows="4" placeholder="Example: Meet near Shell station, white Dacia Logan.">{{ old('notes') }}</textarea>
                        </div>
                        <div class="col-12 d-grid"><button class="btn btn-primary btn-lg">Publish Ride</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
