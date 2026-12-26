@extends('layouts.admin')
@section('title', $service->exists ? 'Edit service' : 'New service')
@section('content')
<h1 class="text-2xl font-semibold">{{ $service->exists ? 'Edit service' : 'New service' }}</h1>
@include('admin.partials.locale-editing-notice')
<form method="post" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="mt-6 max-w-3xl space-y-4 rounded-xl bg-white p-6 shadow-sm">
@csrf
@if($service->exists) @method('PUT') @endif
<div><label class="admin-label">Title</label><input name="title" value="{{ old('title', $service->title) }}" required class="admin-input"></div>
<div><label class="admin-label">Slug</label><input name="slug" value="{{ old('slug', $service->slug) }}" class="admin-input" placeholder="auto from title"></div>
<div><label class="admin-label">Parent</label>
<select name="parent_id" class="admin-input"><option value="">— root —</option>
@foreach($parents as $p)
<option value="{{ $p->id }}" @selected(old('parent_id', $service->parent_id)==$p->id)>{{ $p->title }}</option>
@endforeach
</select></div>
<div><label class="admin-label">Lead</label><textarea name="lead" rows="2" class="admin-input">{{ old('lead', $service->lead) }}</textarea></div>
<div><label class="admin-label">Description</label><textarea name="description" rows="4" class="admin-input">{{ old('description', $service->description) }}</textarea></div>
<div><label class="admin-label">Content (HTML)</label><textarea name="content" rows="8" class="admin-input">{{ old('content', $service->content) }}</textarea></div>
<div class="grid gap-4 sm:grid-cols-2">
<div><label class="admin-label">Icon</label><input name="icon" value="{{ old('icon', $service->icon) }}" class="admin-input"></div>
<div><label class="admin-label">Color</label><input name="color" value="{{ old('color', $service->color) }}" class="admin-input"></div>
</div>
<div><label class="admin-label">Image path</label><input name="image" value="{{ old('image', $service->image) }}" class="admin-input" placeholder="cms/..."></div>
<div><label class="admin-label">Technologies (comma-separated)</label><input name="technologies" value="{{ old('technologies', collect($service->technologies)->implode(', ')) }}" class="admin-input"></div>
<div class="grid gap-4 sm:grid-cols-3">
<div><label class="admin-label">Sort</label><input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="admin-input"></div>
<div><label class="admin-label">Listing type</label><select name="listing_type" class="admin-input"><option value="1" @selected(old('listing_type',$service->listing_type)==1)>Main list</option><option value="2" @selected(old('listing_type',$service->listing_type)==2)>Link only</option></select></div>
<div class="flex items-end gap-2 pb-2"><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))> Active</label></div>
</div>
<div><label class="admin-label">Meta title</label><input name="meta_title" value="{{ old('meta_title', $service->meta_title) }}" class="admin-input"></div>
<div><label class="admin-label">Meta description</label><textarea name="meta_description" rows="2" class="admin-input">{{ old('meta_description', $service->meta_description) }}</textarea></div>
<button class="admin-btn" type="submit">Save</button>
</form>
@endsection
