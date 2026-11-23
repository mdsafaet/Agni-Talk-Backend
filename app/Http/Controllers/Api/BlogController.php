<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index(): JsonResponse
    {
        $blogs = Blog::query()
            ->published()
            ->select([
                'id',
                'title',
                'slug',
                'cover_image',
                'excerpt',
                'created_at',
                'updated_at',
            ])
            ->latest('created_at')
            ->latest('id')
            ->paginate(9);

        $blogs->through(fn (Blog $blog): array => [
            'id' => $blog->id,
            'title' => $blog->title,
            'slug' => $blog->slug,
            'cover_image_url' => $this->coverUrl($blog),
            'excerpt' => $blog->excerpt,
            'created_at' => $blog->created_at?->toISOString(),
            'updated_at' => $blog->updated_at?->toISOString(),
        ]);

        return response()->json($blogs);
    }

    public function show(string $slug): JsonResponse
    {
        $blog = Blog::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json([
            'data' => [
                'id' => $blog->id,
                'title' => $blog->title,
                'slug' => $blog->slug,
                'cover_image_url' => $this->coverUrl($blog),
                'excerpt' => $blog->excerpt,
                'content' => $blog->content,
                'created_at' => $blog->created_at?->toISOString(),
                'updated_at' => $blog->updated_at?->toISOString(),
            ],
        ]);
    }

    private function coverUrl(Blog $blog): ?string
    {
        if (! $blog->cover_image) {
            return null;
        }

        return Storage::disk('public')->url($blog->cover_image);
    }
}