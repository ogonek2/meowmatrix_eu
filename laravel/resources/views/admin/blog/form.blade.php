@extends('layouts.admin')
@section('title', $item->exists ? 'Edit post' : 'New post')
@section('content')
@include('admin.partials.locale-editing-notice')
<form method="post" action="{{ $item->exists ? route('admin.blog.update', $item) : route('admin.blog.store') }}" class="max-w-3xl space-y-4 rounded-xl bg-white p-6 shadow-sm">
@csrf @if($item->exists) @method('PUT') @endif
<div><label class="admin-label">Title</label><input name="title" value="{{ old('title',$item->title) }}" required class="admin-input"></div>
<div><label class="admin-label">Slug</label><input name="slug" value="{{ old('slug',$item->slug) }}" class="admin-input"></div>
<div>
    <label class="admin-label">Category</label>
    <select name="blog_category_id" class="admin-input">
        <option value="">—</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(old('blog_category_id', $item->blog_category_id) == $cat->id)>{{ $cat->name }}</option>
        @endforeach
    </select>
</div>
<div><label class="admin-label">Excerpt</label><textarea name="excerpt" rows="3" class="admin-input">{{ old('excerpt',$item->excerpt) }}</textarea></div>
<div><label class="admin-label">Content (HTML)</label><textarea name="content" rows="16" class="admin-input font-mono text-xs">{{ old('content',$item->content) }}</textarea></div>
<div><label class="admin-label">Author</label><input name="author" value="{{ old('author',$item->author) }}" class="admin-input"></div>
<div><label class="admin-label">Image path / URL</label><input name="image" value="{{ old('image',$item->image) }}" class="admin-input"></div>
<div><label class="admin-label">OG image</label><input name="og_image" value="{{ old('og_image',$item->og_image) }}" class="admin-input"></div>
<div><label class="admin-label">Meta title</label><input name="meta_title" value="{{ old('meta_title',$item->meta_title) }}" class="admin-input"></div>
<div><label class="admin-label">Meta description</label><textarea name="meta_description" rows="2" class="admin-input">{{ old('meta_description',$item->meta_description) }}</textarea></div>
<div><label class="admin-label">Meta keywords</label><input name="meta_keywords" value="{{ old('meta_keywords',$item->meta_keywords) }}" class="admin-input"></div>
<div><label class="admin-label">Published at</label><input type="datetime-local" name="published_at" value="{{ old('published_at', optional($item->published_at)->format('Y-m-d\TH:i')) }}" class="admin-input"></div>
<div><label class="admin-label">Sort</label><input type="number" name="sort_order" value="{{ old('sort_order',$item->sort_order ?? 0) }}" class="admin-input"></div>
@if($tags->isNotEmpty())
<div>
    <label class="admin-label">Tags</label>
    <div class="flex flex-wrap gap-3">
        @foreach($tags as $tag)
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}" @checked(in_array($tag->id, old('tag_ids', $selectedTags), true))>
                {{ $tag->name }}
            </label>
        @endforeach
    </div>
</div>
@endif
<div><label class="admin-label">Markets (comma codes: eu,pl,nl,ie,se — empty = all hosts)</label><input name="markets" value="{{ old('markets', collect($item->markets)->implode(',')) }}" class="admin-input" placeholder="pl,eu"></div>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$item->is_featured))> Featured</label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active ?? true))> Active</label>
<button class="admin-btn">Save</button>
@if($item->exists)
    <button form="delete-post" class="ml-3 text-sm text-red-600" onclick="return confirm('Delete this post?')">Delete</button>
@endif
</form>
@if($item->exists)
<form id="delete-post" method="post" action="{{ route('admin.blog.destroy', $item) }}">@csrf @method('DELETE')</form>
@endif
@endsection
