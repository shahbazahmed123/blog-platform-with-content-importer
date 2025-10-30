<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Services\JsonPlaceholderImportService;
use App\Services\FakeStoreImportService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $posts = BlogPost::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        BlogPost::create([
            'title' => $request->title,
            'content' => $request->content,
            'status' => $request->status,
            'source' => 'manual',
            'external_id' => null,
        ]);

        return redirect()->route('admin.index')->with('success', 'Blog post created successfully!');
    }

    public function show(BlogPost $post)
    {
        return view('admin.show', compact('post'));
    }

    public function edit(BlogPost $post)
    {
        return view('admin.edit', compact('post'));
    }

    public function update(Request $request, BlogPost $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.index')->with('success', 'Blog post updated successfully!');
    }

    public function destroy(BlogPost $post)
    {
        $post->delete();
        return redirect()->route('admin.index')->with('success', 'Blog post deleted successfully!');
    }

    public function import(Request $request)
    {
        $source = $request->get('source', 'random');
        
        try {
            $blogPost = null;

            switch ($source) {
                case 'jsonplaceholder':
                    $service = new JsonPlaceholderImportService();
                    $blogPost = $service->importRandomPost();
                    break;

                case 'fakestore':
                    $service = new FakeStoreImportService();
                    $blogPost = $service->importRandomPost();
                    break;

                case 'random':
                    $services = [
                        new JsonPlaceholderImportService(),
                        new FakeStoreImportService()
                    ];
                    $service = $services[array_rand($services)];
                    $blogPost = $service->importRandomPost();
                    break;
            }

            if ($blogPost) {
                return redirect()->route('admin.index')->with('success', 
                    "Successfully imported: {$blogPost->title} from {$blogPost->source}");
            } else {
                return redirect()->route('admin.index')->with('error', 'Failed to import content');
            }

        } catch (\Exception $e) {
            return redirect()->route('admin.index')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }
}
