@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="mx-auto max-w-md rounded border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-xl font-semibold">Admin login</h1>
        <p class="mt-1 text-sm text-slate-600">Use your admin account credentials.</p>

        @if ($errors->any())
            <div class="mt-4 rounded border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-900">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="post" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700" for="email">Email</label>
                <input class="mt-1 w-full rounded border border-slate-300 px-3 py-2 text-sm" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700" for="password">Password</label>
                <input class="mt-1 w-full rounded border border-slate-300 px-3 py-2 text-sm" id="password" type="password" name="password" required>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                Remember me
            </label>
            <button type="submit" class="w-full rounded bg-slate-900 px-3 py-2 text-sm font-medium text-white hover:bg-slate-800">Sign in</button>
        </form>
    </div>
@endsection
