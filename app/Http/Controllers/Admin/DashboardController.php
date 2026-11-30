<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Gallery;
use App\Models\User;
use App\Models\Contact;
use Illuminate\Http\Request;

class DashboardController extends Controller 
{
    public function index() {
        $stats = [
            'total_news'     => News::count(),
            'total_gallery'  => Gallery::count(),
            'total_users'    => User::where('role', 'user')->count(),
        ];
        $recentNews = News::latest()->take(5)->get();
        $recentMessages = Contact::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentNews', 'recentMessages'));
    }

    public function contactsIndex() {
        $contacts = Contact::latest()->paginate(10);
        return view('admin.contacts.index', compact('contacts'));
    }

    public function contactsDelete($id) {
        Contact::findOrFail($id)->delete();
        return back()->with('success', 'Pesan berhasil dihapus.');
    }
}