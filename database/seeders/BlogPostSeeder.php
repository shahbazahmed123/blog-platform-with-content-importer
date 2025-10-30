<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create some sample manual posts
        BlogPost::create([
            'title' => 'Welcome to Our Blog Platform',
            'content' => 'This is a sample blog post created manually. Our platform supports importing content from external APIs like JSONPlaceholder and FakeStore, transforming different data structures into consistent blog posts.',
            'status' => 'published',
            'source' => 'manual',
            'external_id' => null,
        ]);

        BlogPost::create([
            'title' => 'How Content Import Works',
            'content' => 'Our content import system uses a service pattern to handle different API sources. Each service extends a base ApiImportService class and implements its own data transformation logic. This makes it easy to add new API sources in the future.',
            'status' => 'published',
            'source' => 'manual',
            'external_id' => null,
        ]);

        BlogPost::create([
            'title' => 'Draft Post Example',
            'content' => 'This is an example of a draft post. Draft posts are not visible on the public homepage but can be managed through the admin panel.',
            'status' => 'draft',
            'source' => 'manual',
            'external_id' => null,
        ]);
    }
}
