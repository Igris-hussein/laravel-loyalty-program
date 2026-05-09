@extends('admin.layouts.app')

@section('title', 'Redemptions')
@section('heading', 'Redemptions')

@section('content')
    <div class="overflow-x-auto rounded border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">User</th>
                <th class="px-4 py-3">Reward</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Redeemed</th>
                <th class="px-4 py-3">Update</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($redemptions as $rx)
                <tr class="border-t border-slate-100">
                    <td class="px-4 py-3">{{ $rx->id }}</td>
                    <td class="px-4 py-3">{{ $rx->user?->email }}</td>
                    <td class="px-4 py-3">{{ $rx->reward?->name }}</td>
                    <td class="px-4 py-3">{{ $rx->status }}</td>
                    <td class="px-4 py-3">{{ $rx->redeemed_at }}</td>
                    <td class="px-4 py-3">
                        <form method="post" action="{{ route('admin.redemptions.update', $rx) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PUT')
                            <select name="status" class="rounded border border-slate-300 px-2 py-1 text-xs">
                                <option value="pending" @selected($rx->status === 'pending')>pending</option>
                                <option value="fulfilled" @selected($rx->status === 'fulfilled')>fulfilled</option>
                                <option value="cancelled" @selected($rx->status === 'cancelled')>cancelled</option>
                            </select>
                            <button type="submit" class="rounded border border-slate-300 px-2 py-1 text-xs">Save</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $redemptions->links() }}</div>
@endsection
