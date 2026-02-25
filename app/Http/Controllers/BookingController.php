<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BookingController extends Controller
{
    public function store(Request $request, Trip $trip)
    {
        if ($trip->driver_id === Auth::id()) {
            return back()->with('error', 'You cannot book your own trip.');
        }

        if (!in_array($trip->status, ['open', 'full'], true) || $trip->seats_available < 1) {
            return back()->with('error', 'This trip is not available anymore.');
        }

        $validated = $request->validate([
            'seats' => ['required', 'integer', 'min:1', 'max:4'],
            'pickup_note' => ['nullable', 'string', 'max:255'],
            'dropoff_note' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['seats'] > $trip->seats_available) {
            return back()->with('error', 'Not enough seats available.');
        }

        $existing = Booking::where('trip_id', $trip->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existing) {
            return back()->with('error', 'You already requested/booked this trip.');
        }

        Booking::create([
            'trip_id' => $trip->id,
            'user_id' => Auth::id(),
            'seats' => $validated['seats'],
            'pickup_note' => $validated['pickup_note'] ?? null,
            'dropoff_note' => $validated['dropoff_note'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Seat request sent to the driver.');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => ['required', 'in:accepted,rejected'],
        ]);

        $booking->load('trip');

        if ($booking->trip->driver_id !== Auth::id()) {
            abort(403);
        }

        DB::transaction(function () use ($request, $booking) {
            $booking->refresh();
            $trip = $booking->trip()->lockForUpdate()->first();
            $booking = $booking->fresh();

            if ($booking->status !== 'pending') {
                return;
            }

            if ($request->status === 'accepted') {
                if ($trip->seats_available < $booking->seats) {
                    throw new RuntimeException('Not enough seats left.');
                }

                $trip->seats_available -= $booking->seats;
                if ($trip->seats_available <= 0) {
                    $trip->status = 'full';
                }
                $trip->save();

                $booking->status = 'accepted';
                $booking->save();
            }

            if ($request->status === 'rejected') {
                $booking->status = 'rejected';
                $booking->save();
            }
        });

        return back()->with('success', 'Booking updated.');
    }
}
