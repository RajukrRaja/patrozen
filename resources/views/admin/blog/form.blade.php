@extends('layouts.admin')
@section('title', $post->exists ? 'Edit article' : 'New article')
@section('page-title', $post->exists ? 'Edit article' : 'New article')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/blog.css') }}">
<link rel="stylesheet" href="{{ asset('css/blog-editor.css') }}">
@php
    $editorManifestPath = public_path('build/manifest.json');
    $editorManifest = is_file($editorManifestPath) ? json_decode(file_get_contents($editorManifestPath), true) : [];
@endphp
@if(isset($editorManifest['resources/js/admin-blog-editor.js']) || \Illuminate\Support\Facades\Vite::isRunningHot())
    @vite('resources/js/admin-blog-editor.js')
@endif
@endpush
@section('content')
<div class="ws-intro blog-editor-nav">
    <a href="{{ route('admin.blog.index') }}">← Articles</a>
    @if($post->exists)
        <div class="ws-actions">
            <a class="ws-btn secondary" href="{{ route('admin.blog.preview', $post) }}" target="_blank" rel="noopener">Preview saved</a>
            @if($post->display_status === 'published')
                <a class="ws-btn secondary" href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener">View live</a>
            @endif
        </div>
    @endif
</div>
<form class="blog-editor ws-form" id="blog-editor-form" method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}">
    @csrf
    @if($post->exists) @method('PUT') @endif
    <div class="blog-edit-columns">
        <div class="blog-editor-main">
            <section class="ws-card blog-editor-content">
                <label for="blog-title">Title</label>
                <input id="blog-title" name="title" required maxlength="180" value="{{ old('title', $post->title) }}" placeholder="Article title">
                <label for="blog-slug">URL slug</label>
                <input id="blog-slug" name="slug" value="{{ old('slug', $post->slug) }}" maxlength="180" pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="Auto-generated" @if($post->exists) readonly @endif>
                <label for="blog-excerpt">Excerpt</label>
                <textarea id="blog-excerpt" class="blog-excerpt" name="excerpt" maxlength="500" required>{{ old('excerpt', $post->excerpt) }}</textarea>
                <div class="blog-editor-header">
                    <label id="blog-body-label" for="blog-body">Article body</label>
                    <div class="blog-editor-modes" id="blog-editor-modes" role="group" aria-label="Editing mode" hidden>
                        <button type="button" data-mode="visual" aria-pressed="false">Visual</button>
                        <button type="button" data-mode="source" aria-pressed="true">Markdown</button>
                        <button type="button" id="blog-expand" aria-pressed="false" aria-label="Expand editor" title="Expand editor"><i class="bi bi-arrows-fullscreen" aria-hidden="true"></i></button>
                    </div>
                </div>
                <div id="blog-editor-surface" class="blog-editor-surface" data-upload-url="{{ route('admin.blog.images') }}">
                    <div id="blog-visual-editor" hidden></div>
                    <textarea name="content" id="blog-body" required maxlength="100000" spellcheck="true">{{ old('content', $post->content) }}</textarea>
                    <div class="blog-editor-footer">
                        <span id="blog-word-count" role="status">0 words</span>
                        <span id="blog-editor-message" role="status"></span>
                    </div>
                </div>
            </section>
            <section class="ws-card blog-editor-seo">
                <h2>SEO</h2>
                <label>Focus keyword<input name="focus_keyword" maxlength="150" value="{{ old('focus_keyword', $post->focus_keyword) }}"></label>
                <label>Meta title<input name="meta_title" maxlength="100" id="meta-title" value="{{ old('meta_title', $post->meta_title) }}" placeholder="Uses article title"></label>
                <small id="title-count">0 / 60 characters</small>
                <label>Meta description<textarea class="blog-excerpt" name="meta_description" id="meta-description" maxlength="200" placeholder="Uses excerpt">{{ old('meta_description', $post->meta_description) }}</textarea></label>
                <small id="description-count">0 / 160 characters</small>
                <label class="blog-checkbox"><input type="checkbox" name="noindex" value="1" @checked(old('noindex', $post->noindex))> Exclude from search engines</label>
            </section>
        </div>
        <aside class="blog-editor-sidebar">
            <section class="ws-card">
                <h2>Publishing</h2>
                <label>Status
                    <select name="status">
                        @foreach(['draft'=>'Draft','published'=>'Publish / schedule','archived'=>'Archived'] as $key=>$label)
                            <option value="{{ $key }}" @selected(old('status', $post->status) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Publish date (IST)<input type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at?->timezone('Asia/Kolkata')->format('Y-m-d\TH:i')) }}"></label>
                <small>Blank date publishes immediately.</small>
                <button class="ws-btn blog-save" type="submit" id="blog-save">Save article</button>
            </section>
            <section class="ws-card">
                <h2>Organization</h2>
                <label>Category<input name="category" required maxlength="100" value="{{ old('category', $post->category) }}"></label>
                <label>Tags (comma separated)<input name="tags" maxlength="600" value="{{ old('tags', implode(', ', $post->tags ?? [])) }}"></label>
            </section>
            <section class="ws-card">
                <h2>Featured image</h2>
                @if($post->featured_image)
                    <img class="blog-image" src="{{ asset($post->featured_image) }}" alt="{{ $post->image_alt }}">
                @endif
                <label>Upload image<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
                <small>JPG, PNG, WebP · 4 MB max</small>
                <label>Alt text<input name="image_alt" maxlength="180" value="{{ old('image_alt', $post->image_alt) }}"></label>
            </section>
        </aside>
    </div>
</form>
@endsection
@push('scripts')
<script src="{{ asset('js/blog-editor.js') }}?v=2" defer></script>
@endpush
