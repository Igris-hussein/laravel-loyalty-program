<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TierController extends Controller
{
    public function index(): View
    {
        $tiers = Tier::query()->orderBy('required_points')->get();

        return view('admin.tiers.index', compact('tiers'));
    }

    public function create(): View
    {
        return view('admin.tiers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'required_points' => ['required', 'integer', 'min:0'],
            'multiplier' => ['required', 'numeric', 'min:0.01'],
            'color_hex' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        Tier::query()->create($data);

        return redirect()->route('admin.tiers.index')->with('success', 'Tier created successfully.');
    }

    public function edit(Tier $tier): View
    {
        return view('admin.tiers.edit', compact('tier'));
    }

    public function update(Request $request, Tier $tier): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'required_points' => ['required', 'integer', 'min:0'],
            'multiplier' => ['required', 'numeric', 'min:0.01'],
            'color_hex' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $tier->update($data);

        return redirect()->route('admin.tiers.index')->with('success', 'Tier updated successfully.');
    }

    public function destroy(Tier $tier): RedirectResponse
    {
        if ($tier->users()->exists()) {
            return back()->with('error', 'Cannot delete a tier that is assigned to users.');
        }

        $tier->delete();

        return redirect()->route('admin.tiers.index')->with('success', 'Tier deleted successfully.');
    }
}
