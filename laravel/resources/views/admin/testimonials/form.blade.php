@extends('layouts.admin')
@section('title', $item->exists ? 'Edit testimonial' : 'New testimonial')
@section('content')
@include('admin.partials.locale-editing-notice')
<form method="post" action="{{ $item->exists ? route('admin.testimonials.update', $item) : route('admin.testimonials.store') }}" class="max-w-2xl space-y-4 rounded-xl bg-white p-6 shadow-sm">
@csrf @if($item->exists) @method('PUT') @endif
<div><label class="admin-label">Name</label><input name="client_name" value="{{ old('client_name',$item->client_name) }}" required class="admin-input"></div>
<div><label class="admin-label">Position</label><input name="client_position" value="{{ old('client_position',$item->client_position) }}" class="admin-input"></div>
<div><label class="admin-label">Company</label><input name="client_company" value="{{ old('client_company',$item->client_company) }}" class="admin-input"></div>
<div><label class="admin-label">Content</label><textarea name="content" rows="5" required class="admin-input">{{ old('content',$item->content) }}</textarea></div>
<div><label class="admin-label">Rating</label><input type="number" min="1" max="5" name="rating" value="{{ old('rating',$item->rating ?? 5) }}" class="admin-input"></div>
<div><label class="admin-label">Avatar path</label><input name="avatar" value="{{ old('avatar',$item->avatar) }}" class="admin-input"></div>
<div><label class="admin-label">Sort</label><input type="number" name="sort_order" value="{{ old('sort_order',$item->sort_order ?? 0) }}" class="admin-input"></div>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active))> Active</label>
<button class="admin-btn">Save</button>
</form>
@endsection