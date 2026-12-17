@extends('layouts.app')
@section('title', 'Delivery Confirmation & Feedback')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Aid Delivery Confirmation & Victim Feedback</h3>
        <small class="text-muted">Confirm arrived relief packages or report missing/damaged supplies.</small>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Back to Dashboard</a>
</div>

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <!-- Left Column: Submit Confirmation / Missing Report Form -->
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-danger text-white fw-semibold">
                Submit Delivery Confirmation / Report
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('feedback.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Select Dispatched Aid Batch</label>
                        <select name="delivery_log_id" class="form-select" required>
                            @foreach ($deliveries as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->batch_code }} — {{ Str::limit($item->package_summary, 40) }}
                                    ({{ ucfirst(str_replace('_', ' ', $item->delivery_status)) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Arrival Status</label>
                        <select name="confirmation_type" class="form-select" required>
                            <option value="received_complete">Arrived Complete (All Items Verified)</option>
                            <option value="missing_items">Missing Supplies Reported</option>
                            <option value="damaged_goods">Damaged / Unusable Supplies Reported</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Service & Delivery Rating (1–5)</label>
                        <select name="rating" class="form-select" required>
                            <option value="5" selected>5 - Excellent / Fast Delivery</option>
                            <option value="4">4 - Good</option>
                            <option value="3">3 - Average / Delayed</option>
                            <option value="2">2 - Incomplete</option>
                            <option value="1">1 - Critical Issue</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Missing / Damaged Items (Required if not complete)</label>
                        <input type="text" name="missing_items_detail" class="form-control"
                               placeholder="e.g., 2 water bottles missing, 1 blanket torn"
                               value="{{ old('missing_items_detail') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Additional Comments (Optional)</label>
                        <textarea name="comments" class="form-control" rows="3"
                                  placeholder="Any notes for the dispatch team...">{{ old('comments') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-danger w-100">Submit Confirmation</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Dispatched Batches & Confirmation Logs -->
    <div class="col-lg-7">
        <h5 class="mb-3">Your Assigned Relief Deliveries</h5>

        @forelse ($deliveries as $delivery)
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $delivery->batch_code }}</h6>
                            <small class="text-muted">From: {{ $delivery->dispatch_hub }}</small>
                        </div>
                        @if ($delivery->delivery_status === 'delivered')
                            <span class="badge bg-success">Confirmed Delivered</span>
                        @elseif ($delivery->delivery_status === 'issue_reported')
                            <span class="badge bg-danger">Missing / Issue Reported</span>
                        @else
                            <span class="badge bg-warning text-dark">In Transit</span>
                        @endif
                    </div>

                    <p class="mb-2 small"><strong>Contents:</strong> {{ $delivery->package_summary }}</p>

                    @if ($delivery->feedback)
                        <div class="bg-light border rounded p-2 small mt-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>
                                    <strong>Status:</strong> {{ ucwords(str_replace('_', ' ', $delivery->feedback->confirmation_type)) }}
                                    | <strong>Rating:</strong> {{ $delivery->feedback->rating }}/5
                                </span>
                                <form method="POST" action="{{ route('feedback.destroy', $delivery->feedback) }}"
                                      onsubmit="return confirm('Retract this confirmation and reset status?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">Reset</button>
                                </form>
                            </div>
                            @if ($delivery->feedback->missing_items_detail)
                                <div class="text-danger mt-1">
                                    <strong>Reported Issue:</strong> {{ $delivery->feedback->missing_items_detail }}
                                </div>
                            @endif
                            @if ($delivery->feedback->comments)
                                <div class="text-muted mt-1">
                                    <strong>Notes:</strong> {{ $delivery->feedback->comments }}
                                </div>
                            @endif
                        </div>
                    @else
                        <small class="text-muted">Awaiting your confirmation using the form on the left.</small>
                    @endif
                </div>
            </div>
        @empty
            <div class="alert alert-info">No aid deliveries logged for your account yet.</div>
        @endforelse
    </div>
</div>
@endsection
