@extends('admin.layouts.app')

@section('title', 'User')
@section('heading', 'User detail')

@section('content')
    <div class="rounded border border-slate-200 bg-white p-4 shadow-sm">
        <h1 class="text-xl font-semibold">{{ $user->name }}</h1>
        <p class="text-sm text-slate-600">{{ $user->email }}</p>
        <dl class="mt-4 grid gap-3 text-sm md:grid-cols-3">
            <div>
                <dt class="text-slate-500">Tier</dt>
                <dd class="font-medium">{{ $user->tier?->name }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Points balance</dt>
                <dd class="font-medium">{{ $user->points_balance }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Lifetime points</dt>
                <dd class="font-medium">{{ $user->lifetime_points }}</dd>
            </div>
        </dl>
    </div>

    <div class="rounded border border-slate-200 bg-white p-4 shadow-sm">
        <h2 class="text-lg font-semibold">Transactions</h2>
        <table class="mt-3 w-full text-left text-sm">
            <thead class="text-xs uppercase text-slate-500">
            <tr>
                <th class="py-2">ID</th>
                <th class="py-2">Amount</th>
                <th class="py-2">Points</th>
                <th class="py-2">When</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($transactions as $tx)
                <tr class="border-t border-slate-100">
                    <td class="py-2">{{ $tx->id }}</td>
                    <td class="py-2">{{ $tx->amount }}</td>
                    <td class="py-2">{{ $tx->points_earned }}</td>
                    <td class="py-2">{{ $tx->created_at }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="mt-3">{{ $transactions->links() }}</div>
    </div>

    <div class="rounded border border-slate-200 bg-white p-4 shadow-sm">
        <h2 class="text-lg font-semibold">Redemptions</h2>
        <table class="mt-3 w-full text-left text-sm">
            <thead class="text-xs uppercase text-slate-500">
            <tr>
                <th class="py-2">Reward</th>
                <th class="py-2">Status</th>
                <th class="py-2">Redeemed</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($redemptions as $rx)
                <tr class="border-t border-slate-100">
                    <td class="py-2">{{ $rx->reward?->name }}</td>
                    <td class="py-2">{{ $rx->status }}</td>
                    <td class="py-2">{{ $rx->redeemed_at }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="mt-3">{{ $redemptions->links() }}</div>
    </div>
@endsection
