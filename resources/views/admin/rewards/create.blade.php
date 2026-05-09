@extends('admin.layouts.app')

@section('title', 'Create reward')
@section('heading', 'Create reward')

@section('content')
    <form method="post" action="{{ route('admin.rewards.store') }}" class="max-w-xl space-y-4 rounded border border-slate-200 bg-white p-4 shadow-sm">
        @csrf
        @include('admin.rewards._form', ['reward' => null])
        <button class="rounded bg-slate-900 px-4 py-2 text-sm font-medium text-white" type="submit">Save</button>
        <a class="ml-2 text-sm underline" href="{{ route('admin.rewards.index') }}">Cancel</a>
    </form>
@endsection
