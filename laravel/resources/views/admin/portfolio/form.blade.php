@extends('layouts.admin')
@section('title', $item->exists ? 'Edit case' : 'New case')
@section('content')
<h1 class="text-2xl font-semibold">{{ $item->exists ? 'Edit case' : 'New case' }}</h1>
@include('admin.partials.locale-editing-notice')
<form method="post" action="{{ $item->exists ? route('admin.portfolio.update', $item) : route('admin.portfolio.store') }}" class="mt-6 max-w-3xl space-y-4 rounded-xl bg-white p-6 shadow-sm">
@csrf @if($item->exists) @method('PUT') @endif
<div><label class="admin-label">Title</label><input name="title" value="{{ old('title',$item->title) }}" required class="admin-input"></div>
<div><label class="admin-label">Slug</label><input name="slug" value="{{ old('slug',$item->slug) }}" class="admin-input"></div>
<div><label class="admin-label">Client</label><input name="client_name" value="{{ old('client_name',$item->client_name) }}" class="admin-input"></div>
<div><label class="admin-label">Category</label><input name="category" value="{{ old('category',$item->category) }}" class="admin-input"></div>
<div><label class="admin-label">Description</label><textarea name="description" rows="3" class="admin-input">{{ old('description',$item->description) }}</textarea></div>
<div><label class="admin-label">Content HTML</label><textarea name="content" rows="8" class="admin-input">{{ old('content',$item->content) }}</textarea></div>
<div><label class="admin-label">Image path</label><input name="image" value="{{ old('image',$item->image) }}" class="admin-input"></div>
<div><label class="admin-label">Project URL</label><input name="project_url" value="{{ old('project_url',$item->project_url) }}" class="admin-input"></div>
<div><label class="admin-label">Technologies</label><input name="technologies" value="{{ old('technologies', collect($item->technologies)->implode(', ')) }}" class="admin-input"></div>
<div><label class="admin-label">Challenges</label><textarea name="challenges" rows="3" class="admin-input">{{ old('challenges',$item->challenges) }}</textarea></div>
<div><label class="admin-label">Solutions</label><textarea name="solutions" rows="3" class="admin-input">{{ old('solutions',$item->solutions) }}</textarea></div>
<div class="flex flex-wrap gap-4">
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active))> Active</label>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$item->is_featured))> Featured</label>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_demo" value="1" @checked(old('is_demo',$item->is_demo))> Demo / concept</label>
</div>
<div><label class="admin-label">Markets (comma codes: eu,pl,nl,ie,se — empty = all)</label><input name="markets" value="{{ old('markets', collect($item->markets)->implode(',')) }}" class="admin-input" placeholder="pl,eu"></div>
<div><label class="admin-label">Demo badge label</label><input name="demo_label" value="{{ old('demo_label',$item->demo_label) }}" class="admin-input" placeholder="Demo / concept project"></div>
<div><label class="admin-label">Demo disclaimer</label><textarea name="demo_disclaimer" rows="2" class="admin-input">{{ old('demo_disclaimer',$item->demo_disclaimer) }}</textarea></div>
<div><label class="admin-label">Sort</label><input type="number" name="sort_order" value="{{ old('sort_order',$item->sort_order ?? 0) }}" class="admin-input"></div>
<div><label class="admin-label">Meta title</label><input name="meta_title" value="{{ old('meta_title',$item->meta_title) }}" class="admin-input"></div>
<div><label class="admin-label">Meta description</label><textarea name="meta_description" rows="2" class="admin-input">{{ old('meta_description',$item->meta_description) }}</textarea></div>
<button class="admin-btn">Save</button>
</form>
@endsection