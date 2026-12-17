<?php

namespace App\Http\Controllers;

use App\Models\Shelter;
use App\Models\ShelterBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ShelterController extends Controller
{
    // View all active community rescue camps
    public function browse(Request $request)
    {
        $query = Shelter::where('is_active', true);

        if ($request->filled('ward_zone')) {
            $query->where('ward_zone', 'like', '%' . $request->ward_zone . '%');
        }

        $shelters = $query->orderByDesc('available_slots')->get();
        $user = Auth::user();
        $familyProfile = $user->familyProfile;

        // Check if citizen already has an active (reserved or checked_in) booking
        $activeBooking = $user->shelterBookings()
            ->whereIn('status', ['reserved', 'checked_in'])
            ->with('shelter')
            ->first();

        return view('shelters.browse', compact('shelters', 'familyProfile', 'activeBooking'));
    }

    // Reserve sleeping capacity slots for a household
    public function book(Request $request, Shelter $shelter)
    {
        $user = Auth::user();

        $alreadyBooked = $user->shelterBookings()
            ->whereIn('status', ['reserved', 'checked_in'])
            ->exists();

        if ($alreadyBooked) {
            return redirect()->route('shelters.status')
                ->with('error', 'You already have an active shelter booking. Cancel it before booking another.');
        }

        $validated = $request->validate([
            'slots_booked' => ['required', 'integer', 'min:1', 'max:20'],
            'special_notes' => ['nullable', 'string', 'max:255'],
        ]);

        if (!$shelter->is_active || $shelter->available_slots < $validated['slots_booked']) {
            return back()->with('error', 'Not enough available sleeping slots at this shelter.');
        }

        DB::transaction(function () use ($user, $shelter, $validated) {
            ShelterBooking::create([
                'user_id' => $user->id,
                'shelter_id' => $shelter->id,
                'slots_booked' => $validated['slots_booked'],
                'status' => 'reserved',
                'special_notes' => $validated['special_notes'] ?? null,
            ]);

            $shelter->decrement('available_slots', $validated['slots_booked']);
        });

        return redirect()->route('shelters.status')
            ->with('success', 'Shelter slots reserved! Please check in when you arrive at the camp.');
    }

    // View booking & check-in status
    public function status()
    {
        $bookings = Auth::user()->shelterBookings()
            ->with('shelter')
            ->latest()
            ->get();

        return view('shelters.status', compact('bookings'));
    }

    // Confirm physical arrival (Check-in)
    public function checkIn(ShelterBooking $booking)
    {
        if ($booking->user_id !== Auth::id() || $booking->status !== 'reserved') {
            abort(403);
        }

        $booking->update([
            'status' => 'checked_in',
            'checked_in_at' => now(),
        ]);

        return redirect()->route('shelters.status')
            ->with('success', 'Checked in successfully! Your household slots are now confirmed.');
    }

    // Cancel booking and release slots back to shelter capacity
    public function cancel(ShelterBooking $booking)
    {
        if ($booking->user_id !== Auth::id() || !in_array($booking->status, ['reserved', 'checked_in'])) {
            abort(403);
        }

        DB::transaction(function () use ($booking) {
            $booking->shelter->increment('available_slots', $booking->slots_booked);
            $booking->update(['status' => 'cancelled']);
        });

        return redirect()->route('shelters.browse')
            ->with('success', 'Booking cancelled and sleeping slots released back to the shelter.');
    }
}
