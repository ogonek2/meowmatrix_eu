@extends('layouts.admin')
@section('title', $item->exists ? 'Edit team member' : 'New team member')
@section('content')
@include('admin.partials.locale-editing-notice')
<form method="post" action="{{ $item->exists ? route('admin.team.update', $item) : route('admin.team.store') }}" class="max-w-2xl space-y-4 rounded-xl bg-white p-6 shadow-sm">
@csrf @if($item->exists) @method('PUT') @endif
<div><label class="admin-label">Name</label><input name="name" value="{{ old('name',$item->name) }}" required class="admin-input"></div>
<div><label class="admin-label">Slug</label><input name="slug" value="{{ old('slug',$item->slug) }}" class="admin-input"></div>
<div><label class="admin-label">Role</label><input name="role" value="{{ old('role',$item->role) }}" required class="admin-input"></div>
<div><label class="admin-label">Short bio</label><textarea name="short_bio" rows="2" class="admin-input">{{ old('short_bio',$item->short_bio) }}</textarea></div>
<div><label class="admin-label">Bio HTML</label><textarea name="bio" rows="6" class="admin-input">{{ old('bio',$item->bio) }}</textarea></div>
<div><label class="admin-label">Photo path</label><input name="photo" value="{{ old('photo',$item->photo) }}" class="admin-input"></div>
<div><label class="admin-label">Technologies</label><input name="technologies" value="{{ old('technologies', collect($item->technologies)->implode(', ')) }}" class="admin-input" placeholder="Comma-separated"></div>
<div><label class="admin-label">Accent color</label><input name="color" value="{{ old('color',$item->color) }}" class="admin-input" placeholder="#F5C518"></div>
<div><label class="admin-label">Location</label><input name="location" value="{{ old('location',$item->location) }}" class="admin-input"></div>
<div class="grid gap-4 sm:grid-cols-2">
    <div><label class="admin-label">Experience years</label><input type="number" name="experience_years" value="{{ old('experience_years',$item->experience_years) }}" class="admin-input"></div>
    <div><label class="admin-label">Seniority</label><input name="seniority_level" value="{{ old('seniority_level',$item->seniority_level) }}" class="admin-input"></div>
</div>
<div class="grid gap-4 sm:grid-cols-1">
    <div><label class="admin-label">LinkedIn URL</label><input type="url" name="linkedin_url" value="{{ old('linkedin_url',$item->linkedin_url) }}" class="admin-input" placeholder="https://"></div>
    <div><label class="admin-label">GitHub URL</label><input type="url" name="github_url" value="{{ old('github_url',$item->github_url) }}" class="admin-input" placeholder="https://"></div>
    <div><label class="admin-label">Portfolio URL</label><input type="url" name="portfolio_url" value="{{ old('portfolio_url',$item->portfolio_url) }}" class="admin-input" placeholder="https://"></div>
</div>
<div><label class="admin-label">Sort</label><input type="number" name="sort_order" value="{{ old('sort_order',$item->sort_order ?? 0) }}" class="admin-input"></div>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active))> Active</label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="show_on_detail_page" value="1" @checked(old('show_on_detail_page',$item->show_on_detail_page))> Detail page</label>
<button class="admin-btn">Save</button>
</form>
@endsection
