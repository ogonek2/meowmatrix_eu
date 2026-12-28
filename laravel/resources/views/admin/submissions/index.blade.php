@extends('layouts.admin')
@section('title','Submissions')
@section('content')
<div class="mb-4 flex items-center justify-between"><h1 class="text-2xl font-semibold">Form submissions</h1>
<div class="flex gap-2 text-sm"><a href="?">Inbox</a><a href="?spam=1">Spam</a></div></div>
<div class="overflow-x-auto rounded-xl bg-white shadow-sm"><table class="min-w-full text-left text-sm"><thead class="text-slate-500"><tr>
<th class="px-4 py-3">When</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Status</th>
</tr></thead><tbody>
@foreach($items as $item)
<tr class="border-t"><td class="px-4 py-3">{{ $item->created_at }}</td><td class="px-4 py-3">{{ $item->type }}</td>
<td class="px-4 py-3"><a class="text-sky-700" href="{{ route('admin.submissions.show', $item) }}">{{ $item->name }}</a></td>
<td class="px-4 py-3">{{ $item->email }}</td><td class="px-4 py-3">{{ $item->is_spam ? 'spam' : $item->status }}</td></tr>
@endforeach
</tbody></table></div><div class="mt-4">{{ $items->links() }}</div>
@endsection