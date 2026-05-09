@extends('admin.layouts.app')

@section('title', 'Transactions')
@section('heading', 'Transactions')

@section('content')
    <form method="get" class="flex flex-wrap items-end gap-3 rounded border border-slate-200 bg-white p-4 shadow-sm">
        <div>
            <label class="block text-xs font-medium text-slate-600">User ID</label>
            <input class="mt-1 rounded border border-slate-300 px-3 py-2 text-sm" type="number" name="user_id" value="{{ request('user_id') }}">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600">Date from</label>
            <input class="mt-1 rounded border border-slate-300 px-3 py-2 text-sm" type="date" name="date_from" value="{{ request('date_from') }}">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-600">Date to</label>
            <input class="mt-1 rounded border border-slate-300 px-3 py-2 text-sm" type="date" name="date_to" value="{{ request('date_to') }}">
        </div>
        <button class="rounded bg-slate-900 px-4 py-2 text-sm font-medium text-white" type="submit">Filter</button>
        <a class="text-sm underline" href="{{ route('admin.transactions.index') }}">Reset</a>
    </form>

    <div class="overflow-x-auto rounded border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">User</th>
                <th class="px-4 py-3">Amount</th>
                <th class="px-4 py-3">Points</th>
                <th class="px-4 py-3">When</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($transactions as $tx)
                <tr class="border-t border-slate-100">
                    <td class="px-4 py-3">{{ $tx->id }}</td>
                    <td class="px-4 py-3">{{ $tx->user?->email }}</td>
                    <td class="px-4 py-3">{{ $tx->amount }}</td>
                    <td class="px-4 py-3">{{ $tx->points_earned }}</td>
                    <td class="px-4 py-3">{{ $tx->created_at }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $transactions->links() }}</div>
@endsection
