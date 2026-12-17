<?php

namespace App\Http\Controllers;

use App\Models\DeliveryLog;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FeedbackController extends Controller
{
    // Show dispatched packages and submitted confirmations/reports
    public function index()
    {
        $user = Auth::user();

        // Auto-seed sample packages if this citizen has none yet (helpful for live demo/viva)
        if ($user->deliveryLogs()->count() === 0) {
            DeliveryLog::create([
                'user_id' => $user->id,
                'batch_code' => 'BATCH-' . $user->id . '-' . rand(100, 999),
                'package_summary' => 'Standard Relief Kit (10kg Rice, 5L Clean Water, 2 Blankets)',
                'dispatch_hub' => 'Badda Regional Supply Hub',
                'delivery_status' => 'in_transit',
                'dispatched_at' => now()->subHours(2),
            ]);
        }

        $deliveries = $user->deliveryLogs()
            ->with('feedback')
            ->latest()
            ->get();

        return view('feedback.submit', compact('deliveries'));
    }

    // Submit delivery confirmation or missing supply report
    public function store(Request $request)
    {
        $validated = $request->validate([
            'delivery_log_id' => ['required', 'exists:delivery_logs,id'],
            'confirmation_type' => ['required', 'in:received_complete,missing_items,damaged_goods'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'missing_items_detail' => ['nullable', 'string', 'max:255'],
            'comments' => ['nullable', 'string', 'max:500'],
        ]);

        $delivery = DeliveryLog::where('id', $validated['delivery_log_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($validated['confirmation_type'] !== 'received_complete' && empty($validated['missing_items_detail'])) {
            return back()
                ->withInput()
                ->with('error', 'Please specify which items were missing or damaged.');
        }

        DB::transaction(function () use ($delivery, $validated) {
            Feedback::updateOrCreate(
                ['delivery_log_id' => $delivery->id, 'user_id' => Auth::id()],
                [
                    'confirmation_type' => $validated['confirmation_type'],
                    'rating' => $validated['rating'],
                    'missing_items_detail' => $validated['missing_items_detail'] ?? null,
                    'comments' => $validated['comments'] ?? null,
                ]
            );

            $delivery->update([
                'delivery_status' => $validated['confirmation_type'] === 'received_complete'
                    ? 'delivered'
                    : 'issue_reported',
                'confirmed_at' => now(),
            ]);
        });

        return redirect()->route('feedback.index')
            ->with('success', 'Delivery confirmation and feedback recorded successfully.');
    }

    // Delete/retract a feedback entry and reset delivery back to in_transit
    public function destroy(Feedback $feedback)
    {
        if ($feedback->user_id !== Auth::id()) {
            abort(403);
        }

        DB::transaction(function () use ($feedback) {
            $feedback->deliveryLog->update([
                'delivery_status' => 'in_transit',
                'confirmed_at' => null,
            ]);

            $feedback->delete();
        });

        return redirect()->route('feedback.index')
            ->with('success', 'Confirmation retracted. Delivery status reset to In Transit.');
    }
}
