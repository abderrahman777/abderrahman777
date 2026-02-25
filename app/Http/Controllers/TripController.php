<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $query = Trip::with('driver')
            ->whereIn('status', ['open', 'full'])
            ->where('departure_time', '>=', now())
            ->orderBy('departure_time');

        if ($request->filled('from_city')) {
            $query->where('from_city', 'like', '%' . $request->from_city . '%');
        }

        if ($request->filled('to_city')) {
            $query->where('to_city', 'like', '%' . $request->to_city . '%');
        }

        if ($request->filled('date')) {
            $query->whereDate('departure_time', $request->date);
        }

        if ($request->filled('seats')) {
            $query->where('seats_available', '>=', (int) $request->seats);
        }

        $trips = $query->paginate(10)->withQueryString();

        return view('trips.index', compact('trips'));
    }

    public function create()
    {
        return view('trips.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_city' => ['required', 'string', 'max:100'],
            'to_city' => ['required', 'string', 'max:100', 'different:from_city'],
            'departure_time' => ['required', 'date', 'after:now'],
            'seats_total' => ['required', 'integer', 'min:1', 'max:8'],
            'price_per_seat' => ['required', 'numeric', 'min:0', 'max:9999'],
            'distance_km' => ['nullable', 'integer', 'min:1', 'max:5000'],
            'toll_cost' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'detour_minutes' => ['nullable', 'integer', 'min:0', 'max:60'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $trip = Trip::create([
            'driver_id' => Auth::id(),
            'from_city' => $validated['from_city'],
            'to_city' => $validated['to_city'],
            'departure_time' => $validated['departure_time'],
            'seats_total' => $validated['seats_total'],
            'seats_available' => $validated['seats_total'],
            'price_per_seat' => $validated['price_per_seat'],
            'distance_km' => $validated['distance_km'] ?? null,
            'toll_cost' => $validated['toll_cost'] ?? 0,
            'detour_minutes' => $validated['detour_minutes'] ?? 0,
            'allow_luggage' => $request->boolean('allow_luggage'),
            'women_only' => $request->boolean('women_only'),
            'smoking_allowed' => $request->boolean('smoking_allowed'),
            'pet_allowed' => $request->boolean('pet_allowed'),
            'notes' => $validated['notes'] ?? null,
            'status' => 'open',
        ]);

        return redirect()->route('trips.show', $trip)->with('success', 'Trip created successfully.');
    }

    public function show(Trip $trip)
    {
        $trip->load([
            'driver',
            'bookings.user',
            'acceptedBookings.user',
            'pendingBookings.user',
        ]);

        $isOwner = Auth::id() === $trip->driver_id;

        $myBooking = null;
        if (Auth::check() && !$isOwner) {
            $myBooking = $trip->bookings()->where('user_id', Auth::id())->first();
        }

        return view('trips.show', compact('trip', 'isOwner', 'myBooking'));
    }

    public function myRides()
    {
        $myTrips = Trip::with('pendingBookings.user')
            ->where('driver_id', Auth::id())
            ->latest()
            ->get();

        $myBookings = Booking::with(['trip.driver'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('trips.my-rides', compact('myTrips', 'myBookings'));
    }
}
