<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Gallery;
use App\Models\Contact;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $news = News::latest()->take(5)->get();
        $galleries = Gallery::latest()->take(6)->get();
        return view('home', compact('news', 'galleries'));
    }

    public function berita() {
        // Mengambil 1 berita terbaru untuk headline
        $headline = News::latest()->first();
        // Mengambil berita lainnya kecuali yang sudah jadi headline
        $otherNews = News::latest()->skip(1)->take(8)->get();
        
        // SESUAIKAN: folder 'berita' sesuai gambar VS Code kamu
        return view('berita.index', compact('headline', 'otherNews'));
    }

    public function detailBerita($id) {
        $news = News::findOrFail($id);
        // SESUAIKAN: folder 'berita' sesuai gambar VS Code kamu
        return view('berita.detail', compact('news'));
    }

    public function galeri() {
        $galleries = Gallery::latest()->get();
        // SESUAIKAN: folder 'galeri' sesuai gambar VS Code kamu
        return view('galeri.index', compact('galleries'));
    }

    public function storeContact(Request $request) {
        $request->validate([
            'subject' => 'required|string|max:255',
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        Contact::create($request->all());
        return back()->with('success', 'Pesan anda telah terkirim!');
    }
}