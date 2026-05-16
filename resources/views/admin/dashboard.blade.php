@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    @if(session('success'))
        <div class="mb-4 rounded bg-green-100 p-4 text-green-700 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        <div class="rounded border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-xs uppercase tracking-wide text-slate-500">Total users</div>
            <div class="mt-2 text-2xl font-semibold">{{ $stats['total_users'] }}</div>
        </div>
        <div class="rounded border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-xs uppercase tracking-wide text-slate-500">Points awarded (sum)</div>
            <div class="mt-2 text-2xl font-semibold">{{ number_format($stats['total_points']) }}</div>
        </div>
        <div class="rounded border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-xs uppercase tracking-wide text-slate-500">Active rewards</div>
            <div class="mt-2 text-2xl font-semibold">{{ $stats['active_rewards'] }}</div>
        </div>
        <div class="rounded border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-xs uppercase tracking-wide text-slate-500">Pending redemptions</div>
            <div class="mt-2 text-2xl font-semibold">{{ $stats['pending_redemptions'] }}</div>
        </div>
        <div class="rounded border border-slate-200 bg-white p-4 shadow-sm flex flex-col justify-between">
            <div>
                <div class="text-xs uppercase tracking-wide text-slate-500">Inactive Users ({{ env('HARD_EXPIRY_MONTHS', 6) }}mo default)</div>
                <div class="mt-2 text-2xl font-semibold">{{ $stats['inactive_users'] }}</div>
            </div>
            <form action="{{ route('admin.dashboard.expire-tiers') }}" method="POST" class="mt-4 flex items-center gap-2">
                @csrf
                <input type="number" name="duration" value="{{ env('HARD_EXPIRY_MONTHS', 6) }}" min="1" class="w-16 rounded border border-slate-300 px-2 py-1 text-xs shadow-sm" required>
                <select name="unit" class="rounded border border-slate-300 px-2 py-1 text-xs shadow-sm">
                    <option value="months" selected>months</option>
                    <option value="hours">hours</option>
                    <option value="minutes">minutes</option>
                </select>
                <button type="submit" class="rounded bg-red-600 px-3 py-1 text-xs text-white transition hover:bg-red-700" onclick="return confirm('Are you sure you want to run expiry with this threshold?')">
                    Run Expiry
                </button>
            </form>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded border border-slate-200 bg-white p-4 shadow-sm">
            <h2 class="text-lg font-semibold">Users by tier</h2>
            <table class="mt-4 w-full text-left text-sm">
                <thead>
                <tr class="border-b border-slate-200 text-slate-500">
                    <th class="py-2">Tier</th>
                    <th class="py-2">Users</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($stats['users_by_tier'] as $tier)
                    <tr class="border-b border-slate-100">
                        <td class="py-2">{{ $tier->name }}</td>
                        <td class="py-2">{{ $tier->users_count }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="rounded border border-slate-200 bg-white p-4 shadow-sm">
            <h2 class="text-lg font-semibold">Top reward (by redemptions)</h2>
            @if ($stats['top_reward'])
                <p class="mt-2 text-sm text-slate-700">{{ $stats['top_reward']->name }}</p>
                <p class="text-sm text-slate-500">Redemptions: {{ $stats['top_reward']->users_count }}</p>
            @else
                <p class="mt-2 text-sm text-slate-500">No data yet.</p>
            @endif
        </div>
    </div>
@endsection
