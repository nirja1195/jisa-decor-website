<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DealerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Dealer::orderBy('state_tab')->orderBy('city')->orderBy('name');
        if ($request->filled('state_tab')) {
            $query->where('state_tab', $request->input('state_tab'));
        }
        if ($request->filled('search')) {
            $s = '%' . $request->input('search') . '%';
            $query->where(fn ($q) => $q->where('name', 'like', $s)->orWhere('city', 'like', $s));
        }
        $dealers = $query->paginate(30)->withQueryString();

        return view('admin.dealers.index', compact('dealers'));
    }

    public function create(): View
    {
        return view('admin.dealers.form', ['dealer' => new Dealer()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateDealer($request);
        Dealer::create($data);
        return redirect()->route('admin.dealers.index')->with('success', 'Dealer added successfully.');
    }

    public function edit(Dealer $dealer): View
    {
        return view('admin.dealers.form', compact('dealer'));
    }

    public function update(Request $request, Dealer $dealer): RedirectResponse
    {
        $data = $this->validateDealer($request);
        $dealer->update($data);
        return redirect()->route('admin.dealers.index')->with('success', 'Dealer updated successfully.');
    }

    public function destroy(Dealer $dealer): RedirectResponse
    {
        $dealer->delete();
        return redirect()->route('admin.dealers.index')->with('success', 'Dealer deleted.');
    }

    private function validateDealer(Request $request): array
    {
        $validated = $request->validate([
            'state_tab' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        return [
            'state_tab' => $validated['state_tab'],
            'state' => $validated['state'],
            'city' => $validated['city'],
            'city_slug' => Str::slug($validated['city']),
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ];
    }
}
