@extends('layouts.admin')
@section('title','Submission #'.$submission->id)
@section('content')
<h1 class="text-2xl font-semibold">Submission #{{ $submission->id }}</h1>
<div class="mt-6 max-w-3xl space-y-3 rounded-xl bg-white p-6 shadow-sm text-sm">
<p><strong>Type:</strong> {{ $submission->type }}</p>
<p><strong>Name:</strong> {{ $submission->name }}</p>
<p><strong>Email:</strong> {{ $submission->email }}</p>
<p><strong>Phone:</strong> {{ $submission->phone }}</p>
@if(!empty($submission->payload['messenger']))
<p><strong>Messenger:</strong> {{ $submission->payload['messenger'] }}</p>
@endif
<p><strong>Company:</strong> {{ $submission->company }}</p>
<p><strong>Status:</strong> {{ $submission->status }} @if($submission->is_spam)(spam: {{ $submission->spam_reason }})@endif</p>
<p><strong>Telegram:</strong> {{ $submission->telegram_sent ? 'sent' : 'not sent' }} {{ $submission->telegram_error }}</p>
<pre class="overflow-x-auto rounded bg-slate-50 p-4 text-xs">{{ json_encode($submission->payload, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
@if($submission->status === 'new')
<form method="post" action="{{ route('admin.submissions.reviewed', $submission) }}">@csrf<button class="admin-btn">Mark reviewed</button></form>
@endif
</div>
@endsection