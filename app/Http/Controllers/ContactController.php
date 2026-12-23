<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact.index');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'yourname' => ['required', 'string', 'max:255'],
            'firmname' => ['nullable', 'string', 'max:255'],
            'cityname' => ['nullable', 'string', 'max:255'],
            'emailadd' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/', 'max:50'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        Enquiry::create([
            'source' => 'contact',
            'full_name' => $validated['yourname'],
            'firm_name' => $validated['firmname'] ?? null,
            'city' => $validated['cityname'] ?? null,
            'email' => $validated['emailadd'],
            'phone' => $validated['phone'],
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for contacting us. Our team will get back to you shortly.',
            ]);
        }

        return back()->with('contact_success', 'Thank you for contacting us. Our team will get back to you shortly.');
    }
}
