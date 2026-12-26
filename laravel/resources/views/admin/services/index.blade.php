@extends('layouts.admin')
@section('title','Services')
@section('content')
<div class="mb-4 flex items-center justify-between">
  <h1 class="text-2xl font-semibold">Services</h1>
  <a href="{{ route('admin.services.create') }}" class="admin-btn">New service</a>
</div>
<div class="overflow-x-auto rounded-xl bg-white shadow-sm">
<table class="min-w-full text-left text-sm">
<thead class="text-slate-500"><tr>
<th class="px-4 py-3">Title</th><th class="px-4 py-3">Slug</th><th class="px-4 py-3">Parent</th><th class="px-4 py-3">Active</th><th class="px-4 py-3"></th>
</tr></thead>
<tbody>
@foreach($services as $service)
<tr class="border-t border-slate-100">
<td class="px-4 py-3 font-medium">{{ \App\Support\CmsLocale::display($service, 'title') }}</td>
<td class="px-4 py-3 font-mono text-xs">{{ \App\Support\CmsLocale::display($service, 'slug') }}</td>
<td class="px-4 py-3">{{ $service->parent ? \App\Support\CmsLocale::display($service->parent, 'title') : '—' }}</td>
<td class="px-4 py-3">{{ $service->is_active ? 'yes' : 'no' }}</td>
<td class="px-4 py-3 text-right space-x-2">
<a class="text-sky-700" href="{{ route('admin.services.edit', $service) }}">Edit</a>
<form class="inline" method="post" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')
<button class="text-red-600">Delete</button></form>
</td></tr>
@endforeach
</tbody></table>
</div>
<div class="mt-4">{{ $services->links() }}</div>
@endsection
