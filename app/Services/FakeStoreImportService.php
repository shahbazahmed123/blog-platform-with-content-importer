<?php

namespace App\Services;

class FakeStoreImportService extends ApiImportService
{
    protected string $source = 'fakestore';
    protected string $baseUrl = 'https://fakestoreapi.com';

    protected function getRandomId(): int
    {
        // FakeStore API has products from 1 to 20
        return rand(1, 20);
    }

    protected function getApiUrl(int $id): string
    {
        return "{$this->baseUrl}/products/{$id}";
    }

    protected function transformToBlogPost(array $data): array
    {
        $title = $data['title'] ?? 'Untitled Product';
        $description = $data['description'] ?? 'No description available';
        $price = $data['price'] ?? 0;
        $category = $data['category'] ?? 'uncategorized';

        // Transform product data into blog post format
        $content = "**Product Category:** {$category}\n\n";
        $content .= "**Price:** $" . number_format($price, 2) . "\n\n";
        $content .= "**Description:**\n{$description}";

        return [
            'title' => "Product Spotlight: {$title}",
            'content' => $content,
        ];
    }
}
