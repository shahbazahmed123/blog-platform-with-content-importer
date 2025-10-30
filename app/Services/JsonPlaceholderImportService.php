<?php

namespace App\Services;

class JsonPlaceholderImportService extends ApiImportService
{
    protected string $source = 'jsonplaceholder';
    protected string $baseUrl = 'https://jsonplaceholder.typicode.com';

    protected function getRandomId(): int
    {
        // JSONPlaceholder has posts from 1 to 100
        return rand(1, 100);
    }

    protected function getApiUrl(int $id): string
    {
        return "{$this->baseUrl}/posts/{$id}";
    }

    protected function transformToBlogPost(array $data): array
    {
        return [
            'title' => $data['title'] ?? 'Untitled Post',
            'content' => $data['body'] ?? 'No content available',
        ];
    }
}
