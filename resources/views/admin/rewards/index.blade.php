@extends('admin.layouts.app')

@section('title', 'Rewards')
@section('heading', 'Rewards')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold">Rewards</h1>
        <a class="rounded bg-slate-900 px-3 py-2 text-sm font-medium text-white" href="{{ route('admin.rewards.create') }}">New reward</a>
    </div>
    <div class="overflow-x-auto rounded border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Points</th>
                <th class="px-4 py-3">Stock</th>
                <th class="px-4 py-3">Redemptions</th>
                <th class="px-4 py-3">Active</th>
                <th class="px-4 py-3"></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($rewards as $reward)
                <tr class="border-t border-slate-100">
                    <td class="px-4 py-3">{{ $reward->name }}</td>
                    <td class="px-4 py-3">{{ $reward->points_required }}</td>
                    <td class="px-4 py-3">{{ $reward->stock }}</td>
                    <td class="px-4 py-3">{{ $reward->users_count }}</td>
                    <td class="px-4 py-3">
                        <form method="post" action="{{ route('admin.rewards.update', $reward) }}" class="inline-flex items-center gap-2">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="name" value="{{ $reward->name }}">
                            <input type="hidden" name="description" value="{{ $reward->description }}">
                            <input type="hidden" name="points_required" value="{{ $reward->points_required }}">
                            <input type="hidden" name="stock" value="{{ $reward->stock }}">
                            <input type="hidden" name="image_url" value="{{ $reward->image_url }}">
                            <input type="hidden" name="is_active" value="0">
                            <label class="inline-flex items-center gap-2 text-xs">
                                <input type="checkbox" name="is_active" value="1" onchange="this.form.submit()" {{ $reward->is_active ? 'checked' : '' }}>
                                Active
                            </label>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a class="underline" href="{{ route('admin.rewards.edit', $reward) }}">Edit</a>
                        <form class="inline" method="post" action="{{ route('admin.rewards.destroy', $reward) }}" onsubmit="return confirm('Deactivate this reward?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-700 underline">Deactivate</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $rewards->links() }}</div>
@endsection
