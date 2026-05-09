<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RewardRedemption;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RedemptionController extends Controller
{
    public function index(): View
    {
        $redemptions = RewardRedemption::query()
            ->with(['user', 'reward'])
            ->latest('redeemed_at')
            ->paginate(15);

        return view('admin.redemptions.index', compact('redemptions'));
    }

    public function update(Request $request, RewardRedemption $redemption): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,fulfilled,cancelled'],
        ]);

        $redemption->status = $data['status'];

        if ($data['status'] === 'fulfilled') {
            $redemption->fulfilled_at = now();
        } else {
            $redemption->fulfilled_at = null;
        }

        $redemption->save();

        return redirect()->route('admin.redemptions.index')->with('success', 'Redemption updated successfully.');
    }
}
