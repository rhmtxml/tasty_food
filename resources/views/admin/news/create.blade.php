@extends('layouts.admin')
@section('page-title', 'Tambah Berita')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        {{-- Tampilkan Error Validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('news.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold">Judul Berita</label>
                <input type="text" name="title" class="form-control rounded-3 @error('title') is-invalid @enderror" placeholder="Masukkan judul..." value="{{ old('title') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Konten</label>
                <textarea name="content" class="form-control rounded-3" rows="5" required>{{ old('content') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Gambar Cover</label>
                <input type="file" name="image" class="form-control rounded-3" required>
                <small class="text-muted">Format: JPG, PNG, JPEG. Maks: 2MB</small>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">Terbitkan Berita</button>
                <a href="{{ route('news.index') }}" class="btn btn-light px-4 rounded-pill">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection