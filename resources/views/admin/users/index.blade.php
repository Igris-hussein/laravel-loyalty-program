@extends('admin.layouts.app')

@section('title', 'Users')
@section('heading', 'Users')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold">Users</h1>
    </div>
    <div class="overflow-x-auto rounded border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Tier</th>
                <th class="px-4 py-3">Points</th>
                <th class="px-4 py-3"></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($users as $user)
                <tr class="border-t border-slate-100">
                    <td class="px-4 py-3">{{ $user->name }}</td>
                    <td class="px-4 py-3">{{ $user->email }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-medium">{{ $user->tier?->name ?? '—' }}</span>
                    </td>
                    <td class="px-4 py-3">{{ $user->points_balance }}</td>
                    <td class="px-4 py-3 text-right">
                        <a class="text-slate-900 underline" href="{{ route('admin.users.show', $user) }}">View</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
@endsection
