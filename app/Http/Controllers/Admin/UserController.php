<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->with('tier')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        $user->load('tier');
        $transactions = $user->transactions()->latest()->paginate(15, ['*'], 'tx_page');
        $redemptions = $user->rewardRedemptions()->with('reward')->latest('redeemed_at')->paginate(15, ['*'], 'rx_page');

        return view('admin.users.show', compact('user', 'transactions', 'redemptions'));
    }
}
