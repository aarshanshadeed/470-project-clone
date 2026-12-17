@extends('layouts.app')
@section('title', 'My Shelter Bookings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">My Shelter Bookings & Check-in Status</h3>
        <small class="text-muted">Confirm check-in upon arrival or cancel to release your reserved slots.</small>
    </div>
    <a href="{{ route('shelters.browse') }}" class="btn btn-danger">Browse Shelters</a>
</div>

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@forelse ($bookings as $booking)
    <div class="card shadow-sm mb-3">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h5 class="mb-0">{{ $booking->shelter->name }}</h5>
                    @if ($booking->status === 'reserved')
                        <span class="badge bg-warning text-dark">Reserved</span>
                    @elseif ($booking->status === 'checked_in')
                        <span class="badge bg-success">Checked In</span>
                    @else
                        <span class="badge bg-secondary">Cancelled</span>
                    @endif
                </div>
                <p class="text-muted small mb-1">
                    <strong>Zone:</strong> {{ $booking->shelter->ward_zone }} |
                    <strong>Address:</strong> {{ $booking->shelter->address }}
                </p>
                <p class="mb-0 small">
                    <strong>Slots Reserved:</strong> {{ $booking->slots_booked }} person(s)
                    @if ($booking->special_notes)
                        | <strong>Notes:</strong> {{ $booking->special_notes }}
                    @endif
                    @if ($booking->checked_in_at)
                        | <strong>Checked in at:</strong> {{ $booking->checked_in_at->format('d M Y, h:i A') }}
                    @endif
                </p>
            </div>

            <div class="d-flex gap-2">
                @if ($booking->status === 'reserved')
                    <form method="POST" action="{{ route('shelters.checkin', $booking) }}">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Confirm Check-in</button>
                    </form>
                @endif

                @if (in_array($booking->status, ['reserved', 'checked_in']))
                    <form method="POST" action="{{ route('shelters.cancel', $booking) }}"
                          onsubmit="return confirm('Cancel this shelter booking and release the slots?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">Cancel Booking</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-info">
        You have not reserved any shelter slots yet. <a href="{{ route('shelters.browse') }}">Browse active shelters</a>.
    </div>
@endforelse
@endsection
