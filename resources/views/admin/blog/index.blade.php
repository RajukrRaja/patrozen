@extends('layouts.admin')
@section('title','Blog management')
@section('page-title','Blog management')
@section('content')
<div class="ws-intro blog-list-actions"><a class="ws-btn" href="{{ route('admin.blog.create') }}">New article</a></div>
<div class="ws-metrics">@foreach($counts as $label=>$count)<section class="ws-card ws-metric"><span>{{ $label }}</span><strong>{{ $count }}</strong></section>@endforeach</div>
<section class="ws-card" aria-labelledby="publisher-settings-title">
<h2 id="publisher-settings-title">MCP publishing settings</h2>
<p>Set separate daily limits for manual MCP requests and automatic articles. The limits reset at midnight IST. Set either limit to 0 to disable that kind of publishing. Changes do not alter existing articles or normal admin-editor publishing.</p>
@if(!$publisherSettingsReady)
<p role="status">Publishing settings storage is not ready. Apply the settings database migration before changing these values.</p>
@endif
<form method="POST" action="{{ route('admin.blog.publishing-settings') }}">
@csrf @method('PUT')
<div class="ws-actions">
<div><label for="manual-limit">Manual posts per day</label><input id="manual-limit" class="form-control" name="manual_limit" type="number" min="0" max="20" step="1" required value="{{ old('manual_limit', $publisherQuota['manual_limit']) }}" @disabled(!$publisherSettingsReady) aria-describedby="manual-usage"><small id="manual-usage">{{ $publisherQuota['manual_published_today'] }} used · {{ $publisherQuota['manual_remaining'] }} remaining today</small></div>
<div><label for="automatic-limit">Automatic posts per day</label><input id="automatic-limit" class="form-control" name="automatic_limit" type="number" min="0" max="20" step="1" required value="{{ old('automatic_limit', $publisherQuota['automatic_limit']) }}" @disabled(!$publisherSettingsReady) aria-describedby="automatic-usage"><small id="automatic-usage">{{ $publisherQuota['automatic_published_today'] }} used · {{ $publisherQuota['automatic_remaining'] }} remaining today</small></div>
<button class="ws-btn" @disabled(!$publisherSettingsReady)>Save publishing limits</button>
</div>
@error('manual_limit')<p role="alert">{{ $message }}</p>@enderror
@error('automatic_limit')<p role="alert">{{ $message }}</p>@enderror
</form>
<p><strong>{{ $publisherQuota['published_today'] }}</strong> published via MCP today · <strong>{{ $publisherQuota['remaining_today'] }}</strong> slots remaining</p>
</section>
<section class="ws-card"><form method="GET" action="{{ route('admin.blog.index') }}" class="ws-actions">
<label for="article-search">Search</label><input id="article-search" name="q" value="{{ $search }}" placeholder="Title, slug or keyword" class="form-control" style="max-width:280px">
<label for="article-status">Status</label><select id="article-status" name="status"><option value="">All</option>@foreach(['published','scheduled','draft','archived'] as $status)<option value="{{ $status }}" @selected($statusFilter===$status)>{{ ucfirst($status) }}</option>@endforeach</select>
<label for="article-category">Category</label><select id="article-category" name="category"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->category_slug }}" @selected($categoryFilter===$category->category_slug)>{{ $category->category }}</option>@endforeach</select><button class="ws-btn">Filter</button><a href="{{ route('admin.blog.index') }}">Reset</a></form>
<div class="ws-table"><table><thead><tr><th>Article</th><th>Category</th><th>Status</th><th>SEO keyword</th><th>Publish time (IST)</th><th>Actions</th></tr></thead><tbody>
@forelse($posts as $post)<tr><td><a href="{{ route('admin.blog.edit',$post) }}">{{ $post->title }}</a><small>/blog/{{ $post->slug }}</small></td><td>{{ $post->category }}</td><td><span class="ws-status">{{ $post->display_status }}</span>@if($post->noindex)<small>Noindex</small>@endif</td><td>{{ $post->focus_keyword ?: '—' }}</td><td>{{ $post->published_at?->timezone('Asia/Kolkata')->format('d M Y H:i') ?? '—' }}</td><td><div class="ws-actions"><a href="{{ route('admin.blog.edit',$post) }}">Edit</a><a href="{{ route('admin.blog.preview',$post) }}">Preview</a>@if($post->display_status==='published')<a href="{{ route('blog.show',$post->slug) }}" target="_blank" rel="noopener">Live</a>@endif @if($post->status!=='archived')<form method="POST" action="{{ route('admin.blog.archive',$post) }}" onsubmit="return confirm('Archive this article? Its public URL will become unavailable.')">@csrf @method('PATCH')<button class="ws-btn secondary">Archive</button></form>@endif</div></td></tr>@empty<tr><td colspan="6">No articles match this filter.</td></tr>@endforelse
</tbody></table></div>{{ $posts->links() }}</section>
@if($legacy)<section class="ws-card"><h2>Import existing articles</h2><div class="ws-table"><table><thead><tr><th>Article</th><th>Action</th></tr></thead><tbody>@foreach($legacy as $slug=>$entry)<tr><td><a href="{{ route('blog.show',$slug) }}">{{ $entry[0] }}</a></td><td><form method="POST" action="{{ route('admin.blog.import',$slug) }}">@csrf<button class="ws-btn secondary">Import to editor</button></form></td></tr>@endforeach</tbody></table></div></section>@endif
@endsection