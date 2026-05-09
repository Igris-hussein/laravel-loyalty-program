<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — BabiBeauty Loyalty</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
<div class="flex min-h-screen">
    <aside class="w-64 shrink-0 border-r border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-4 py-4">
            <div class="text-lg font-semibold">BabiBeauty</div>
            <div class="text-xs text-slate-500">Loyalty Admin</div>
        </div>
        <nav class="space-y-1 px-2 py-4 text-sm">
            <a class="block rounded px-3 py-2 hover:bg-slate-100 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-100 font-medium' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="block rounded px-3 py-2 hover:bg-slate-100 {{ request()->routeIs('admin.users.*') ? 'bg-slate-100 font-medium' : '' }}" href="{{ route('admin.users.index') }}">Users</a>
            <a class="block rounded px-3 py-2 hover:bg-slate-100 {{ request()->routeIs('admin.tiers.*') ? 'bg-slate-100 font-medium' : '' }}" href="{{ route('admin.tiers.index') }}">Tiers</a>
            <a class="block rounded px-3 py-2 hover:bg-slate-100 {{ request()->routeIs('admin.rewards.*') ? 'bg-slate-100 font-medium' : '' }}" href="{{ route('admin.rewards.index') }}">Rewards</a>
            <a class="block rounded px-3 py-2 hover:bg-slate-100 {{ request()->routeIs('admin.transactions.*') ? 'bg-slate-100 font-medium' : '' }}" href="{{ route('admin.transactions.index') }}">Transactions</a>
            <a class="block rounded px-3 py-2 hover:bg-slate-100 {{ request()->routeIs('admin.redemptions.*') ? 'bg-slate-100 font-medium' : '' }}" href="{{ route('admin.redemptions.index') }}">Redemptions</a>
        </nav>
    </aside>
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between border-b border-slate-200 bg-white px-6 py-4">
            <div class="text-sm text-slate-600">@yield('heading')</div>
            <div class="flex items-center gap-4 text-sm">
                <span class="text-slate-700">{{ auth()->user()->name }}</span>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded border border-slate-300 px-3 py-1 hover:bg-slate-50">Logout</button>
                </form>
            </div>
        </header>
        <main class="flex-1 space-y-4 p-6">
            @if (session('success'))
                <div class="rounded border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="rounded border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">{{ session('error') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
