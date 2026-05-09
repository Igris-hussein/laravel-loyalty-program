@extends('admin.layouts.app')

@section('title', 'Edit tier')
@section('heading', 'Edit tier')

@section('content')
    <form method="post" action="{{ route('admin.tiers.update', $tier) }}" class="max-w-xl space-y-4 rounded border border-slate-200 bg-white p-4 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.tiers._form', ['tier' => $tier])
        <button class="rounded bg-slate-900 px-4 py-2 text-sm font-medium text-white" type="submit">Update</button>
        <a class="ml-2 text-sm underline" href="{{ route('admin.tiers.index') }}">Cancel</a>
    </form>
@endsection
