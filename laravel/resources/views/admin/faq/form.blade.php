@extends('layouts.admin')
@section('title', $item->exists ? 'Edit FAQ' : 'New FAQ')
@section('content')
@include('admin.partials.locale-editing-notice')
<form method="post" action="{{ $item->exists ? route('admin.faq.update', $item) : route('admin.faq.store') }}" class="max-w-2xl space-y-4 rounded-xl bg-white p-6 shadow-sm">
@csrf @if($item->exists) @method('PUT') @endif
<div><label class="admin-label">Question</label><input name="question" value="{{ old('question',$item->question) }}" required class="admin-input"></div>
<div><label class="admin-label">Answer (HTML ok)</label><textarea name="answer" rows="6" required class="admin-input">{{ old('answer',$item->answer) }}</textarea></div>
<div><label class="admin-label">Sort</label><input type="number" name="sort_order" value="{{ old('sort_order',$item->sort_order ?? 0) }}" class="admin-input"></div>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active))> Active</label>
<button class="admin-btn">Save</button>
</form>
@endsection