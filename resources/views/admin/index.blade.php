@extends('layouts.master')

@section('title', 'Admin Panel - Blog Posts')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Blog Posts Management</h1>
                <div>
                    <a href="{{ route('admin.create') }}" class="btn btn-primary me-2">Create New Post</a>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown">
                            Import Content
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <form method="POST" action="{{ route('admin.import') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="source" value="random">
                                    <button type="submit" class="dropdown-item">Random Source</button>
                                </form>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('admin.import') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="source" value="jsonplaceholder">
                                    <button type="submit" class="dropdown-item">JSONPlaceholder</button>
                                </form>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('admin.import') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="source" value="fakestore">
                                    <button type="submit" class="dropdown-item">FakeStore API</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            @if($posts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Source</th>
                                <th>External ID</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($posts as $post)
                                <tr>
                                    <td>{{ $post->id }}</td>
                                    <td>
                                        <a href="{{ route('admin.show', $post) }}" class="text-decoration-none">
                                            {{ Str::limit($post->title, 50) }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $post->status === 'published' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($post->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($post->source) }}</span>
                                    </td>
                                    <td>{{ $post->external_id ?? '-' }}</td>
                                    <td>{{ $post->created_at->format('M j, Y') }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('admin.show', $post) }}" class="btn btn-outline-primary">View</a>
                                            <a href="{{ route('admin.edit', $post) }}" class="btn btn-outline-warning">Edit</a>
                                            <form method="POST" action="{{ route('admin.destroy', $post) }}" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" 
                                                        onclick="return confirm('Are you sure you want to delete this post?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center">
                    @if ($posts->hasPages())
                        <nav aria-label="Page navigation">
                            <ul class="pagination">
                                {{-- Previous Page Link --}}
                                @if ($posts->onFirstPage())
                                    <li class="page-item disabled"><span class="page-link">Previous</span></li>
                                @else
                                    <li class="page-item"><a class="page-link" href="{{ $posts->previousPageUrl() }}">Previous</a></li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                                    @if ($page == $posts->currentPage())
                                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if ($posts->hasMorePages())
                                    <li class="page-item"><a class="page-link" href="{{ $posts->nextPageUrl() }}">Next</a></li>
                                @else
                                    <li class="page-item disabled"><span class="page-link">Next</span></li>
                                @endif
                            </ul>
                        </nav>
                    @endif
                </div>
            @else
                <div class="text-center py-5">
                    <h3>No blog posts found</h3>
                    <p class="text-muted">Get started by creating a new post or importing content from external APIs.</p>
                    <a href="{{ route('admin.create') }}" class="btn btn-primary me-2">Create New Post</a>
                    <form method="POST" action="{{ route('admin.import') }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="source" value="random">
                        <button type="submit" class="btn btn-success">Import Random Content</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
