<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\News;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function overview(Request $request)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'admin') {
            return response()->json([
                'status' => false,
                'message' => 'Akses ditolak. Hanya admin yang dapat mengakses endpoint ini.',
            ], 403);
        }

        $totalNews = News::count();
        $totalGallery = Gallery::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalContacts = Contact::count();

        $latestNews = News::latest()->take(5)->get()->map(fn($item) => [
            'id' => $item->id,
            'title' => $item->title,
            'created_at' => $item->created_at->toDateTimeString(),
        ]);

        $latestContacts = Contact::latest()->take(5)->get()->map(fn($item) => [
            'id' => $item->id,
            'name' => $item->name,
            'subject' => $item->subject,
            'created_at' => $item->created_at->toDateTimeString(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data dashboard admin berhasil diambil.',
            'data' => [
                'stats' => [
                    'total_news' => $totalNews,
                    'total_gallery' => $totalGallery,
                    'total_users' => $totalUsers,
                    'total_contacts' => $totalContacts,
                ],
                'chart' => [
                    'labels' => ['Berita', 'Galeri'],
                    'values' => [$totalNews, $totalGallery],
                ],
                'latest_news' => $latestNews,
                'latest_contacts' => $latestContacts,
            ],
        ]);
    }
}
