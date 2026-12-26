<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'EU CMS') · MEOWMATRIX</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-shell">
<div class="mx-auto flex min-h-screen max-w-7xl gap-6 p-4 md:p-6">
    <aside class="hidden w-56 shrink-0 md:block">
        <div class="sticky top-6 rounded-xl bg-white p-4 shadow-sm">
            <p class="mb-4 font-mono text-xs tracking-widest text-sky-600">EU CMS</p>
            <nav class="admin-nav space-y-1">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.services.index') }}">Services</a>
                <a href="{{ route('admin.portfolio.index') }}">Portfolio</a>
                <a href="{{ route('admin.testimonials.index') }}">Testimonials</a>
                <a href="{{ route('admin.team.index') }}">Team</a>
                <a href="{{ route('admin.faq.index') }}">FAQ</a>
                <a href="{{ route('admin.blog.index') }}">Blog</a>
                <a href="{{ route('admin.submissions.index') }}">Submissions</a>
                <a href="{{ site_url('/') }}" target="_blank" rel="noopener">View site</a>
            </nav>
            <form method="post" action="{{ route('admin.logout') }}" class="mt-6">
                @csrf
                <button class="text-sm text-slate-500 hover:text-slate-900" type="submit">Log out</button>
            </form>
        </div>
    </aside>
    <main class="flex-1">
        @if(session('status'))
            <div class="mb-4 rounded-md bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
