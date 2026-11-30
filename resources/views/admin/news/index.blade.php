@extends('layouts.admin')
@section('title', 'Kelola Berita')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-0">
        <h6 class="fw-bold mb-0 text-primary">Daftar Berita</h6>
        <a href="{{ route('news.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Berita
        </a>
    </div>
    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success mx-4 mt-3 border-0 shadow-sm">{{ session('success') }}</div>
        @endif
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Gambar</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($news as $item)
                    <tr>
                        <td class="ps-4">
                            <img src="{{ asset('storage/news/'.$item->image) }}" class="rounded-3" width="70" height="50" style="object-fit: cover;">
                        </td>
                        <td class="fw-medium">{{ Str::limit($item->title, 50) }}</td>
                        <td class="text-muted small">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="text-end pe-4">
                            <div class="btn-group">
                                <a href="{{ route('news.edit', $item->id) }}" class="btn btn-sm btn-outline-warning rounded-start-pill">Edit</a>
                                <form action="{{ route('news.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-end-pill" onclick="return confirm('Hapus berita ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $news->links() }}</div>
    </div>
</div>
@endsection