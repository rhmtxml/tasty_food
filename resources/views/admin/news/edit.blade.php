@extends('layouts.admin')
@section('title', 'Edit Berita')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-bold">Judul Berita</label>
                <input type="text" name="title" class="form-control rounded-3" value="{{ $news->title }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Konten</label>
                <textarea name="content" class="form-control rounded-3" rows="5">{{ $news->content }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Gambar Saat Ini</label><br>
                <img src="{{ asset('storage/news/'.$news->image) }}" width="150" class="rounded mb-2 shadow-sm">
                <input type="file" name="image" class="form-control rounded-3">
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-warning px-4 rounded-pill">Update Berita</button>
                <a href="{{ route('news.index') }}" class="btn btn-light px-4 rounded-pill">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection