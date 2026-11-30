<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        $contact = Contact::create($request->only(['subject', 'name', 'email', 'message']));

        return response()->json([
            'status' => true,
            'message' => 'Pesan berhasil dikirim.',
            'data' => $contact,
        ]);
    }

    public function index(Request $request)
    {
        if ($response = $this->ensureAdmin($request)) {
            return $response;
        }

        $limit = max(1, min((int) $request->input('limit', 20), 100));
        $contacts = Contact::latest()->paginate($limit);

        return response()->json([
            'status' => true,
            'message' => 'Daftar kontak berhasil diambil.',
            'data' => $contacts->items(),
            'pagination' => [
                'total' => $contacts->total(),
                'per_page' => $contacts->perPage(),
                'current_page' => $contacts->currentPage(),
                'last_page' => $contacts->lastPage(),
            ],
        ]);
    }

    public function show(Request $request, $id)
    {
        if ($response = $this->ensureAdmin($request)) {
            return $response;
        }

        $contact = Contact::find($id);

        if (!$contact) {
            return response()->json([
                'status' => false,
                'message' => 'Kontak tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Detail kontak berhasil diambil.',
            'data' => $contact,
        ]);
    }

    public function destroy(Request $request, $id)
    {
        if ($response = $this->ensureAdmin($request)) {
            return $response;
        }

        $contact = Contact::find($id);

        if (!$contact) {
            return response()->json([
                'status' => false,
                'message' => 'Kontak tidak ditemukan.',
            ], 404);
        }

        $contact->delete();

        return response()->json([
            'status' => true,
            'message' => 'Kontak berhasil dihapus.',
        ]);
    }

    protected function ensureAdmin(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            return response()->json([
                'status' => false,
                'message' => 'Akses ditolak. Hanya admin yang dapat mengakses endpoint ini.',
            ], 403);
        }

        return null;
    }
}
