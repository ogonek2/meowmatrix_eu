@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-semibold">Dashboard</h1>
<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach($stats as $label => $value)
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-slate-500">{{ str_replace('_', ' ', $label) }}</p>
            <p class="mt-2 text-3xl font-semibold">{{ $value }}</p>
        </div>
    @endforeach
</div>

<div class="mt-10 rounded-xl bg-white p-5 shadow-sm">
    <h2 class="text-lg font-semibold">Recent submissions</h2>
    <div class="mt-4 overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="text-slate-500">
            <tr>
                <th class="py-2 pr-4">When</th>
                <th class="py-2 pr-4">Type</th>
                <th class="py-2 pr-4">Name</th>
                <th class="py-2 pr-4">Email</th>
                <th class="py-2">Status</th>
            </tr>
            </thead>
            <tbody>
            @forelse($recentSubmissions as $row)
                <tr class="border-t border-slate-100">
                    <td class="py-2 pr-4">{{ $row->created_at?->diffForHumans() }}</td>
                    <td class="py-2 pr-4">{{ $row->type }}</td>
                    <td class="py-2 pr-4"><a class="text-sky-700 hover:underline" href="{{ route('admin.submissions.show', $row) }}">{{ $row->name }}</a></td>
                    <td class="py-2 pr-4">{{ $row->email }}</td>
                    <td class="py-2">{{ $row->is_spam ? 'spam' : $row->status }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-4 text-slate-500">No submissions yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
