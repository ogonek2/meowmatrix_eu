@extends('layouts.admin')
@section('title','Testimonials')
@section('content')
<div class="mb-4 flex items-center justify-between"><h1 class="text-2xl font-semibold">Testimonials</h1><a href="{{ route('admin.testimonials.create') }}" class="admin-btn">New</a></div>
<div class="overflow-x-auto rounded-xl bg-white shadow-sm"><table class="min-w-full text-left text-sm"><thead class="text-slate-500"><tr><th class="px-4 py-3">Title</th><th class="px-4 py-3">Active</th><th class="px-4 py-3"></th></tr></thead><tbody>
@foreach($items as $item)
<tr class="border-t"><td class="px-4 py-3">{{ \App\Support\CmsLocale::display($item, 'client_name') }}</td><td class="px-4 py-3">{{ $item->is_active ? 'yes':'no' }}</td>
<td class="px-4 py-3 text-right space-x-2"><a class="text-sky-700" href="{{ route('admin.testimonials.edit', $item) }}">Edit</a>
<form class="inline" method="post" action="{{ route('admin.testimonials.destroy', $item) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form></td></tr>
@endforeach
</tbody></table></div><div class="mt-4">{{ $items->links() }}</div>
@endsection