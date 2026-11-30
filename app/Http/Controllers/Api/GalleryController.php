<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $limit = max(1, min((int) $request->input('limit', 12), 50));
        $galleries = Gallery::latest()->paginate($limit);

        $items = collect($galleries->items())->map(fn($item) => $this->transform($item));

        return response()->json([
            'status' => true,
            'message' => 'Daftar galeri berhasil diambil.',
            'data' => $items,
            'pagination' => [
                'total' => $galleries->total(),
                'per_page' => $galleries->perPage(),
                'current_page' => $galleries->currentPage(),
                'last_page' => $galleries->lastPage(),
            ],
        ]);
    }

    public function featured(Request $request)
    {
        $limit = max(1, min((int) $request->input('limit', 6), 20));
        $galleries = Gallery::latest()->take($limit)->get()->map(fn($item) => $this->transform($item));

        return response()->json([
            'status' => true,
            'message' => 'Galeri unggulan berhasil diambil.',
            'data' => $galleries,
        ]);
    }

    public function show($id)
    {
        $gallery = Gallery::find($id);

        if (!$gallery) {
            return response()->json([
                'status' => false,
                'message' => 'Galeri tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail galeri berhasil diambil.',
            'data' => $this->transform($gallery),
        ]);
    }

    private function transform(Gallery $gallery): array
    {
        return [
            'id' => $gallery->id,
            'image' => $gallery->image,
            'image_url' => $gallery->image ? url('storage/gallery/' . $gallery->image) : null,
            'created_at' => $gallery->created_at->toDateTimeString(),
        ];
    }
}
