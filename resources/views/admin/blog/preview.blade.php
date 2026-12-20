@extends('layouts.admin')
@section('title','Article preview')
@section('page-title','Private article preview')
@push('styles')<link rel="stylesheet" href="{{ asset('css/blog.css') }}">@endpush
@section('content')
<div class="ws-intro"><a href="{{ route('admin.blog.edit',$post) }}">← Editor</a><span class="ws-status">{{ $post->display_status }}</span></div>
<section class="ws-card"><h2>{{ $post->title }}</h2><p>{{ $post->excerpt }}</p>@if($post->featured_image)<img src="{{ asset($post->featured_image) }}" alt="{{ $post->image_alt }}" style="max-width:100%;height:auto">@endif<article class="blog-content">{!! $post->renderedContent() !!}</article></section>
@endsection