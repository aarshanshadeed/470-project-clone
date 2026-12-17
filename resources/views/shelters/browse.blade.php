@extends('layouts.app')
@section('title', 'Browse Rescue Shelters')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Active Community Rescue Shelters</h3>
        <small class="text-muted">View real-time sleeping slot availability and reserve space for your household.</small>
    </div>
    <a href="{{ route('shelters.status') }}" class="btn btn-outline-danger">My Shelter Bookings</a>
</div>

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if ($activeBooking)
    <div class="alert alert-warning d-flex justify-content-between align-items-center">
        <div>
            <strong>Active Reservation:</strong> You currently have <strong>{{ $activeBooking->slots_booked }} slot(s)</strong>
            ({{ strtoupper(str_replace('_', ' ', $activeBooking->status)) }}) at <strong>{{ $activeBooking->shelter->name }}</strong>.
        </div>
        <a href="{{ route('shelters.status') }}" class="btn btn-sm btn-dark">Manage Booking</a>
    </div>
@endif

<form method="GET" action="{{ route('shelters.browse') }}" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="ward_zone" class="form-control" placeholder="Filter by Ward or Area (e.g., Badda, Gulshan)" value="{{ request('ward_zone') }}">
    </div>
    <div class="col-auto">
        <button class="btn btn-danger">Filter</button>
        @if(request('ward_zone'))
            <a href="{{ route('shelters.browse') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="row g-3">
    @forelse ($shelters as $shelter)
        @php
            $occupancyPct = $shelter->total_capacity > 0
                ? round((($shelter->total_capacity - $shelter->available_slots) / $shelter->total_capacity) * 100)
                : 100;
            $defaultSlots = $familyProfile->total_members ?? $familyProfile->household_size ?? 1;
        @endphp
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title mb-0">{{ $shelter->name }}</h5>
                        <span class="badge {{ $shelter->available_slots > 0 ? 'bg-success' : 'bg-secondary' }}">
                            {{ $shelter->available_slots }} / {{ $shelter->total_capacity }} free
                        </span>
                    </div>
                    <p class="text-muted small mb-1"><strong>Zone:</strong> {{ $shelter->ward_zone }}</p>
                    <p class="text-muted small mb-2"><strong>Address:</strong> {{ $shelter->address }}</p>

                    @if($shelter->facilities)
                        <p class="small mb-3"><span class="badge bg-light text-dark border">{{ $shelter->facilities }}</span></p>
                    @endif

                    <div class="progress mb-3" style="height: 8px;">
                        <div class="progress-bar bg-danger" style="width: {{ $occupancyPct }}%"></div>
                    </div>

                    <div class="mt-auto">
                        @if ($shelter->available_slots > 0 && !$activeBooking)
                            <form method="POST" action="{{ route('shelters.book', $shelter) }}">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small mb-1">Sleeping Slots Needed (Household Size)</label>
                                    <input type="number" name="slots_booked" class="form-control form-control-sm"
                                           min="1" max="{{ min(20, $shelter->available_slots) }}"
                                           value="{{ min($defaultSlots, $shelter->available_slots) }}" required>
                                </div>
                                <div class="mb-2">
                                    <input type="text" name="special_notes" class="form-control form-control-sm"
                                           placeholder="Optional notes (e.g., wheelchair, infant)">
                                </div>
                                <button type="submit" class="btn btn-danger btn-sm w-100">Reserve Slots</button>
                            </form>
                        @elseif ($activeBooking)
                            <button class="btn btn-secondary btn-sm w-100" disabled>Already Booked</button>
                        @else
                            <button class="btn btn-secondary btn-sm w-100" disabled>Camp Full</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">No active shelters found matching your search.</div>
        </div>
    @endforelse
</div>
@endsection
