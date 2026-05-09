@php
    $reward = $reward ?? null;
@endphp
<div>
    <label class="block text-sm font-medium">Name</label>
    <input class="mt-1 w-full rounded border border-slate-300 px-3 py-2 text-sm" name="name" value="{{ old('name', $reward?->name) }}" required>
</div>
<div>
    <label class="block text-sm font-medium">Description</label>
    <textarea class="mt-1 w-full rounded border border-slate-300 px-3 py-2 text-sm" name="description" rows="3">{{ old('description', $reward?->description) }}</textarea>
</div>
<div>
    <label class="block text-sm font-medium">Points required</label>
    <input class="mt-1 w-full rounded border border-slate-300 px-3 py-2 text-sm" type="number" name="points_required" value="{{ old('points_required', $reward?->points_required) }}" required min="1">
</div>
<div>
    <label class="block text-sm font-medium">Stock</label>
    <input class="mt-1 w-full rounded border border-slate-300 px-3 py-2 text-sm" type="number" name="stock" value="{{ old('stock', $reward?->stock ?? 0) }}" required min="0">
</div>
<div>
    <label class="block text-sm font-medium">Image URL (optional)</label>
    <input class="mt-1 w-full rounded border border-slate-300 px-3 py-2 text-sm" name="image_url" value="{{ old('image_url', $reward?->image_url) }}">
</div>
<div class="flex items-center gap-2">
    <input type="hidden" name="is_active" value="0">
    <input id="is_active" type="checkbox" name="is_active" value="1" {{ old('is_active', $reward?->is_active ?? true) ? 'checked' : '' }}>
    <label for="is_active" class="text-sm">Active</label>
</div>
@if ($errors->any())
    <div class="rounded border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-900">{{ $errors->first() }}</div>
@endif
