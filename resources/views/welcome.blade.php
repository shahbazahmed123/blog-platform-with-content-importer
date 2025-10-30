@extends('layouts.master')

@section('title', 'Blog Platform - Latest Posts')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="jumbotron bg-light p-5 rounded mb-4">
                    <h1 class="display-4">Welcome to Blog Platform</h1>
                    <p class="lead">A modern blog platform with content import capabilities from external APIs.</p>
                    <a href="{{ route('admin.index') }}" class="btn btn-primary btn-lg">Manage Posts</a>
                </div>

                @if($posts->count() > 0)
                    <h2 class="mb-4">Latest Published Posts</h2>
                    <div class="row">
                        @foreach($posts as $post)
                            <div class="col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $post->title }}</h5>
                                        <p class="card-text">
                                            {{ Str::limit(strip_tags($post->content), 150) }}
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                {{ $post->created_at->format('M j, Y') }}
                                            </small>
                                            <span class="badge bg-info">{{ ucfirst($post->source) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <h3>No published posts yet</h3>
                        <p class="text-muted">Check back later for new content, or visit the admin panel to create posts.</p>
                        <a href="{{ route('admin.index') }}" class="btn btn-primary">Go to Admin Panel</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
