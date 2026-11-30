<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::query();

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('content', 'like', "%{$search}%");
        }

        $limit = max(1, min((int) $request->input('limit', 10), 50));
        $news = $query->latest()->paginate($limit);

        $items = collect($news->items())->map(fn($item) => $this->transform($item));

        return response()->json([
            'status' => true,
            'message' => 'Daftar berita berhasil diambil.',
            'data' => $items,
            'pagination' => [
                'total' => $news->total(),
                'per_page' => $news->perPage(),
                'current_page' => $news->currentPage(),
                'last_page' => $news->lastPage(),
            ],
        ]);
    }

    public function latest(Request $request)
    {
        $limit = max(1, min((int) $request->input('limit', 5), 20));
        $news = News::latest()->take($limit)->get()->map(fn($item) => $this->transform($item));

        return response()->json([
            'status' => true,
            'message' => 'Berita terbaru berhasil diambil.',
            'data' => $news,
        ]);
    }

    public function show($id)
    {
        $news = News::find($id);

        if (!$news) {
            return response()->json([
                'status' => false,
                'message' => 'Berita tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail berita berhasil diambil.',
            'data' => $this->transform($news),
        ]);
    }

    private function transform(News $news): array
    {
        return [
            'id' => $news->id,
            'title' => $news->title,
            'content' => $news->content,
            'image' => $news->image,
            'image_url' => $news->image ? url('storage/news/' . $news->image) : null,
            'created_at' => $news->created_at->toDateTimeString(),
        ];
    }
}
