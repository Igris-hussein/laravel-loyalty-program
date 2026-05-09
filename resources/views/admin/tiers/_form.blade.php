@php
    $tier = $tier ?? null;
@endphp
<div>
    <label class="block text-sm font-medium">Name</label>
    <input class="mt-1 w-full rounded border border-slate-300 px-3 py-2 text-sm" name="name" value="{{ old('name', $tier?->name) }}" required>
</div>
<div>
    <label class="block text-sm font-medium">Required points</label>
    <input class="mt-1 w-full rounded border border-slate-300 px-3 py-2 text-sm" type="number" name="required_points" value="{{ old('required_points', $tier?->required_points ?? 0) }}" required min="0">
</div>
<div>
    <label class="block text-sm font-medium">Multiplier</label>
    <input class="mt-1 w-full rounded border border-slate-300 px-3 py-2 text-sm" type="number" step="0.01" name="multiplier" value="{{ old('multiplier', $tier?->multiplier ?? '1.00') }}" required min="0.01">
</div>
<div>
    <label class="block text-sm font-medium">Color hex (optional)</label>
    <input class="mt-1 w-full rounded border border-slate-300 px-3 py-2 text-sm" name="color_hex" value="{{ old('color_hex', $tier?->color_hex) }}" placeholder="#RRGGBB">
</div>
@if ($errors->any())
    <div class="rounded border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-900">{{ $errors->first() }}</div>
@endif
