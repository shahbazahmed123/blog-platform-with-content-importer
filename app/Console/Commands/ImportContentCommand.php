<?php

namespace App\Console\Commands;

use App\Services\JsonPlaceholderImportService;
use App\Services\FakeStoreImportService;
use Illuminate\Console\Command;

class ImportContentCommand extends Command
{
    protected $signature = 'import:content {source? : The source to import from (jsonplaceholder, fakestore, or random)}';
    protected $description = 'Import content from external APIs';

    public function handle()
    {
        $source = $this->argument('source') ?? 'random';
        
        $this->info("Starting content import from: {$source}");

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
                    // Randomly choose between the two services
                    $services = [
                        new JsonPlaceholderImportService(),
                        new FakeStoreImportService()
                    ];
                    $service = $services[array_rand($services)];
                    $blogPost = $service->importRandomPost();
                    break;

                default:
                    $this->error("Invalid source. Use: jsonplaceholder, fakestore, or random");
                    return 1;
            }

            if ($blogPost) {
                $this->info("✅ Successfully imported blog post:");
                $this->line("   ID: {$blogPost->id}");
                $this->line("   Title: {$blogPost->title}");
                $this->line("   Source: {$blogPost->source}");
                $this->line("   External ID: {$blogPost->external_id}");
                $this->line("   Status: {$blogPost->status}");
                return 0;
            } else {
                $this->error("❌ Failed to import content");
                return 1;
            }

        } catch (\Exception $e) {
            $this->error("❌ Import failed: " . $e->getMessage());
            return 1;
        }
    }
}
