@extends('layouts.admin')
@section('title', 'Kelola Galeri')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-3">{{ session('success') }}</div>
        @endif

        <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px;">
            <div class="card-body p-4">
                <h6 class="fw-bold text-primary mb-3">Upload Foto Baru</h6>
                <form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3 text-center p-4 border border-2 border-dashed rounded-4 bg-light">
                        <i class="bi bi-cloud-arrow-up fs-1 text-muted"></i>
                        <input type="file" name="image" class="form-control mt-2" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold">Unggah</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="row g-3">
                    @forelse($galleries as $gal)
                    <div class="col-6 col-lg-4">
                        <div class="gallery-item rounded-4 overflow-hidden shadow-sm position-relative">
                            <img src="{{ asset('storage/gallery/'.$gal->image) }}" class="w-100" style="height: 180px; object-fit: cover;">
                            <div class="overlay d-flex align-items-center justify-content-center">
                                <form action="{{ route('gallery.destroy', $gal->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm rounded-circle shadow" onclick="return confirm('Hapus foto?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5 text-muted">Belum ada foto.</div>
                    @endforelse
                </div>
                <div class="mt-4">{{ $galleries->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection