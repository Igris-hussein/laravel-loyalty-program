@extends('admin.layouts.app')

@section('title', 'Tiers')
@section('heading', 'Tiers')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold">Tiers</h1>
        <a class="rounded bg-slate-900 px-3 py-2 text-sm font-medium text-white" href="{{ route('admin.tiers.create') }}">New tier</a>
    </div>
    <div class="overflow-x-auto rounded border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Required points</th>
                <th class="px-4 py-3">Multiplier</th>
                <th class="px-4 py-3">Color</th>
                <th class="px-4 py-3"></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($tiers as $tier)
                <tr class="border-t border-slate-100">
                    <td class="px-4 py-3">{{ $tier->name }}</td>
                    <td class="px-4 py-3">{{ $tier->required_points }}</td>
                    <td class="px-4 py-3">{{ $tier->multiplier }}</td>
                    <td class="px-4 py-3">
                        @if ($tier->color_hex)
                            <span class="inline-flex items-center gap-2"><span class="h-4 w-4 rounded border border-slate-200" style="background: {{ $tier->color_hex }}"></span>{{ $tier->color_hex }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a class="underline" href="{{ route('admin.tiers.edit', $tier) }}">Edit</a>
                        <form class="inline" method="post" action="{{ route('admin.tiers.destroy', $tier) }}" onsubmit="return confirm('Delete this tier?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-700 underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
