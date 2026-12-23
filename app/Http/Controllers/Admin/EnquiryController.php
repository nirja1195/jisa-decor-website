<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Enquiry::with('product')->latest();

        if ($request->filled('source')) {
            $query->where('source', $request->input('source'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('reminder')) {
            match ($request->input('reminder')) {
                'pending' => $query->needsFollowUp(),
                'unread' => $query->where('is_read', false),
                'not_connected' => $query->where('status', '!=', 'resolved')->where('is_connected', false),
                'not_replied' => $query->where('status', '!=', 'resolved')->where('is_replied', false),
                default => null,
            };
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('firm_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%")
                    ->orWhere('product_category', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $enquiries = $query->paginate(25)->withQueryString();

        $summary = [
            'total' => Enquiry::count(),
            'unread' => Enquiry::where('is_read', false)->count(),
            'not_connected' => Enquiry::where('status', '!=', 'resolved')->where('is_connected', false)->count(),
            'not_replied' => Enquiry::where('status', '!=', 'resolved')->where('is_replied', false)->count(),
            'pending_reminders' => Enquiry::needsFollowUp()->count(),
        ];

        $steps = Enquiry::PROCESS_STEPS;

        return view('admin.enquiries.index', compact('enquiries', 'summary', 'steps'));
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Enquiry::PROCESS_STEPS))],
            'is_read' => ['nullable', 'boolean'],
            'is_connected' => ['nullable', 'boolean'],
            'is_replied' => ['nullable', 'boolean'],
            'reminder_at' => ['nullable', 'date'],
            'admin_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $isConnected = $request->boolean('is_connected');
        $isReplied = $request->boolean('is_replied');
        $isRead = $request->boolean('is_read')
            || $isConnected
            || $isReplied
            || in_array($validated['status'], ['read', 'contacted', 'replied', 'in_progress', 'resolved'], true);

        $now = now();

        $enquiry->update([
            'status' => $validated['status'],
            'is_read' => $isRead,
            'read_at' => $isRead ? ($enquiry->read_at ?? $now) : null,
            'is_connected' => $isConnected,
            'connected_at' => $isConnected ? ($enquiry->connected_at ?? $now) : null,
            'is_replied' => $isReplied,
            'replied_at' => $isReplied ? ($enquiry->replied_at ?? $now) : null,
            'reminder_at' => $validated['reminder_at'] ?? null,
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Enquiry updated successfully.',
            ]);
        }

        return back()->with('success', 'Enquiry updated successfully.');
    }

    public function markRead(Request $request, Enquiry $enquiry): RedirectResponse|JsonResponse
    {
        $updates = [
            'is_read' => true,
            'read_at' => $enquiry->read_at ?? now(),
        ];

        if (in_array($enquiry->status, ['new', 'pending'], true)) {
            $updates['status'] = 'read';
        }

        $enquiry->update($updates);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Enquiry marked as read.',
                'status' => $enquiry->status,
                'is_read' => $enquiry->is_read,
                'read_at' => $enquiry->read_at?->format('d M Y, h:i A'),
            ]);
        }

        return back()->with('success', 'Enquiry marked as read.');
    }

    public function updateStatus(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Enquiry::PROCESS_STEPS))],
        ]);

        $newStatus = $validated['status'];
        $now = now();
        $updates = ['status' => $newStatus];

        if (in_array($newStatus, ['read', 'contacted', 'replied', 'in_progress', 'resolved'], true)) {
            $updates['is_read'] = true;
            $updates['read_at'] = $enquiry->read_at ?? $now;
        }

        if (in_array($newStatus, ['contacted', 'replied', 'resolved'], true)) {
            $updates['is_connected'] = true;
            $updates['connected_at'] = $enquiry->connected_at ?? $now;
        }

        if (in_array($newStatus, ['replied', 'resolved'], true)) {
            $updates['is_replied'] = true;
            $updates['replied_at'] = $enquiry->replied_at ?? $now;
        }

        $enquiry->update($updates);

        return back()->with('success', 'Enquiry process step updated.');
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();
        return back()->with('success', 'Enquiry deleted.');
    }
}
