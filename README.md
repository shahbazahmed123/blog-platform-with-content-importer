# Blog Platform with Content Importer

A Laravel-based blog platform that can import content from external APIs and transform different data structures into consistent blog posts.

## Features

- **Blog Management**: Create, edit, view, and delete blog posts through an admin panel
- **Content Import**: Import content from external APIs with duplicate prevention
- **Data Transformation**: Transform different API responses into consistent blog post format
- **Status Management**: Posts can be saved as drafts or published
- **Source Tracking**: Track the source of each post (manual, JSONPlaceholder, FakeStore)

## Supported APIs

1. **JSONPlaceholder API**: `https://jsonplaceholder.typicode.com/posts/{id}`
   - Imports blog posts with title and body content
   
2. **FakeStore API**: `https://fakestoreapi.com/products/{id}`
   - Transforms product data into blog posts with formatted content

## Installation

1. Clone the repository:
```bash
git clone [repository-url]
cd blog-platform-with-content-importer
```

2. Install dependencies:
```bash
composer install
npm install
```

3. Environment setup:
```bash
cp .env.example .env
php artisan key:generate
```

4. Database setup:
```bash
php artisan migrate
```

5. Build assets:
```bash
npm run build
```

6. Start the development server:
```bash
php artisan serve
```

## Usage

### Admin Panel
Visit `/admin` to access the blog management interface where you can:
- View all blog posts
- Create new posts manually
- Edit existing posts
- Delete posts
- Import content from external APIs

### Content Import

#### Via Admin Panel
Use the "Import Content" dropdown in the admin panel to import from:
- Random source (randomly selects between available APIs)
- JSONPlaceholder API
- FakeStore API

#### Via Command Line
```bash
# Import from random source
php artisan import:content

# Import from specific source
php artisan import:content jsonplaceholder
php artisan import:content fakestore
```

### Duplicate Prevention
The system prevents duplicate imports by checking the combination of `source` and `external_id`. If a post with the same external ID from the same source already exists, the import will be skipped.

## Architecture

### Models
- **BlogPost**: Main model with fields for title, content, status, source, and external_id

### Services
- **ApiImportService**: Abstract base class for API import services
- **JsonPlaceholderImportService**: Handles JSONPlaceholder API imports
- **FakeStoreImportService**: Handles FakeStore API imports and transforms product data

### Data Transformation
Each API service implements its own transformation logic:

**JSONPlaceholder**: Direct mapping of title and body
**FakeStore**: Transforms product data into blog format with category, price, and description