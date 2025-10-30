<?php

namespace App\Services;

use App\Models\BlogPost;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

abstract class ApiImportService
{
    protected string $source;
    protected string $baseUrl;

    abstract protected function getRandomId(): int;
    abstract protected function transformToBlogPost(array $data): array;
    abstract protected function getApiUrl(int $id): string;

    public function importRandomPost(): ?BlogPost
    {
        try {
            $randomId = $this->getRandomId();
            $url = $this->getApiUrl($randomId);
            
            Log::info("Importing from {$this->source}", ['url' => $url]);
            
            $response = Http::get($url);
            
            if (!$response->successful()) {
                Log::error("API request failed", [
                    'source' => $this->source,
                    'url' => $url,
                    'status' => $response->status()
                ]);
                return null;
            }

            $data = $response->json();
            
            if (empty($data)) {
                Log::error("Empty response from API", ['source' => $this->source, 'url' => $url]);
                return null;
            }

            // Check if already imported
            $existingPost = BlogPost::where('source', $this->source)
                ->where('external_id', $data['id'])
                ->first();

            if ($existingPost) {
                Log::info("Post already imported", [
                    'source' => $this->source,
                    'external_id' => $data['id']
                ]);
                return $existingPost;
            }

            $transformedData = $this->transformToBlogPost($data);
            $transformedData['source'] = $this->source;
            $transformedData['external_id'] = $data['id'];
            $transformedData['status'] = BlogPost::STATUS_DRAFT;

            $blogPost = BlogPost::create($transformedData);
            
            Log::info("Successfully imported post", [
                'source' => $this->source,
                'external_id' => $data['id'],
                'blog_post_id' => $blogPost->id
            ]);

            return $blogPost;

        } catch (\Exception $e) {
            Log::error("Import failed", [
                'source' => $this->source,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
}
