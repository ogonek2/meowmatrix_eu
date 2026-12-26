@extends('layouts.admin')
@section('title', 'Blog')
@section('content')
<div class="flex items-center justify-between gap-4">
    <h1 class="text-2xl font-semibold">Blog</h1>
    <a href="{{ route('admin.blog.create') }}" class="admin-btn">New post</a>
</div>
<div class="mt-6 overflow-x-auto rounded-xl bg-white shadow-sm">
    <table class="min-w-full text-left text-sm">
        <thead class="text-slate-500">
        <tr>
            <th class="px-4 py-3">Title</th>
            <th class="px-4 py-3">Category</th>
            <th class="px-4 py-3">Published</th>
            <th class="px-4 py-3">Active</th>
            <th class="px-4 py-3"></th>
        </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
            <tr class="border-t border-slate-100">
                <td class="px-4 py-3 font-medium">{{ \App\Support\CmsLocale::display($item, 'title') }}</td>
                <td class="px-4 py-3">{{ $item->category?->name ?? '—' }}</td>
                <td class="px-4 py-3">{{ $item->published_at?->format('Y-m-d') ?? '—' }}</td>
                <td class="px-4 py-3">{{ $item->is_active ? 'yes' : 'no' }}</td>
                <td class="px-4 py-3 text-right">
                    <a class="text-sky-700 hover:underline" href="{{ route('admin.blog.edit', $item) }}">Edit</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-4 py-6 text-slate-500">No posts yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
