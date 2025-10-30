@extends('layouts.master')

@section('title', $post->title)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>{{ $post->title }}</h3>
                    <div>
                        <span class="badge bg-{{ $post->status === 'published' ? 'success' : 'secondary' }} me-2">
                            {{ ucfirst($post->status) }}
                        </span>
                        <span class="badge bg-info">{{ ucfirst($post->source) }}</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($post->source !== 'manual')
                        <div class="alert alert-info mb-3">
                            <strong>Imported Content:</strong> This post was imported from {{ ucfirst($post->source) }} 
                            @if($post->external_id)
                                (External ID: {{ $post->external_id }})
                            @endif
                        </div>
                    @endif

                    <div class="content">
                        {!! nl2br(e($post->content)) !!}
                    </div>

                    <hr>

                    <div class="post-meta text-muted">
                        <small>
                            Created: {{ $post->created_at->format('F j, Y \a\t g:i A') }}
                            @if($post->updated_at != $post->created_at)
                                | Updated: {{ $post->updated_at->format('F j, Y \a\t g:i A') }}
                            @endif
                        </small>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('admin.index') }}" class="btn btn-secondary">← Back to Posts</a>
                    <div>
                        <a href="{{ route('admin.edit', $post) }}" class="btn btn-warning">Edit</a>
                        <form method="POST" action="{{ route('admin.destroy', $post) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('Are you sure you want to delete this post?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
