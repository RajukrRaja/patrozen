@extends('layouts.admin')
@section('title', 'Blog management')
@section('page-title', 'Blog management')
@section('content')
<section class="ws-card" role="status" aria-labelledby="blog-storage-heading">
    <div class="ws-intro">
        <div>
            <h2 id="blog-storage-heading">Blog database setup required</h2>
            <p>The blog database table is missing or incomplete. Editing, importing and publishing are temporarily unavailable until the database migration is verified.</p>
        </div>
        <span class="ws-status">Setup required</span>
    </div>
    <p>Existing editorial resources can still be read on the public website. This check does not delete or change articles.</p>
    <div class="ws-actions">
        <a class="ws-btn secondary" href="{{ route('blog.index') }}" target="_blank" rel="noopener noreferrer">Open public blog</a>
        <a class="ws-btn" href="{{ route('admin.blog.index') }}">Check again</a>
    </div>
    <p class="text-muted small mt-3 mb-0">Server administrator: confirm the blog migration status, back up the database, then apply the reviewed additive migration using the deployment guide. Do not run database reset commands.</p>
</section>
@endsection
