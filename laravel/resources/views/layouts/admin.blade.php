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
@php
    $cmsLocale = \App\Support\CmsLocale::get();
    $cmsLabels = \App\Support\CmsLocale::labels();
@endphp
<div class="mx-auto flex min-h-screen max-w-7xl flex-col gap-4 p-4 md:p-6">
    <header class="rounded-xl bg-white px-4 py-3 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="font-mono text-xs tracking-widest text-sky-600">EU CMS</p>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                Editing: {{ \App\Support\CmsLocale::label() }}
            </span>
        </div>
        <nav class="mt-3 flex flex-wrap gap-1" aria-label="CMS content language">
            @foreach(\App\Support\CmsLocale::codes() as $code)
                <a href="{{ route('admin.cms-locale', $code) }}"
                   class="rounded-md px-3 py-1.5 text-sm font-medium uppercase tracking-wide {{ $cmsLocale === $code ? 'bg-sky-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    {{ $code }}
                </a>
            @endforeach
        </nav>
    </header>
<div class="flex flex-1 gap-6">
    <aside class="hidden w-56 shrink-0 md:block">
        <div class="sticky top-6 rounded-xl bg-white p-4 shadow-sm">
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
    <main class="flex-1 min-w-0">
        @if(session('status'))
            <div class="mb-4 rounded-md bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</div>
</div>
</body>
</html>