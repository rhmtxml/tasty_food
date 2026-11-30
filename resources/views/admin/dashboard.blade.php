@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    {{-- STATS BOXES --}}
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="card bg-primary text-white border-0 rounded-4 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <small class="text-uppercase opacity-75">Total Berita</small>
                        <h3 class="fw-bold mb-0">{{ $stats['total_news'] }}</h3>
                    </div>
                    <i class="bi bi-newspaper fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card bg-info text-white border-0 rounded-4 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <small class="text-uppercase opacity-75">Total Foto</small>
                        <h3 class="fw-bold mb-0">{{ $stats['total_gallery'] }}</h3>
                    </div>
                    <i class="bi bi-images fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card bg-success text-white border-0 rounded-4 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <small class="text-uppercase opacity-75">Total User</small>
                        <h3 class="fw-bold mb-0">{{ $stats['total_users'] }}</h3>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- BARIS TENGAH: KONTAK & BERITA (PANJANGNA SARUA) --}}
    <div class="row g-4 mb-4">
        {{-- PESAN KONTAK TERBARU --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-primary mb-0"><i class="bi bi-envelope-paper me-2"></i>Pesan Kontak</h5>
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-primary rounded-pill px-3">Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentMessages as $msg)
                        <div class="list-group-item py-3 px-4 border-0 border-bottom">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-1 fw-bold text-dark">{{ $msg->name }}</h6>
                                <small class="text-muted">{{ $msg->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-0 small text-secondary text-truncate">{{ $msg->subject }}</p>
                        </div>
                        @empty
                        <div class="p-4 text-center text-muted">Belum ada pesan.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- UPDATE BERITA TERBARU --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-primary mb-0"><i class="bi bi-clock-history me-2"></i>Update Berita</h5>
                    <a href="{{ route('news.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($recentNews as $item)
                        <div class="list-group-item py-3 px-4 border-0 border-bottom d-flex justify-content-between align-items-center">
                            <div class="text-truncate" style="max-width: 80%;">
                                <div class="fw-bold text-dark small mb-1">{{ $item->title }}</div>
                                <small class="text-muted">{{ $item->created_at->format('d M Y') }}</small>
                            </div>
                            <a href="{{ route('news.edit', $item->id) }}" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BARIS PANGHANDAPNA: GALERI TERBARU --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-primary mb-0"><i class="bi bi-images me-2"></i>Foto Galeri Terbaru</h5>
                    <a href="{{ route('gallery.index') }}" class="btn btn-sm btn-primary rounded-pill px-3">Kelola Galeri</a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        {{-- Urang asumsi aya variabel $recentGallery di controller --}}
                        @php
                            $recentGallery = \App\Models\Gallery::latest()->take(6)->get();
                        @endphp
                        @forelse($recentGallery as $gal)
                        <div class="col-4 col-md-2">
                            <div class="rounded-3 overflow-hidden shadow-sm" style="height: 120px;">
                                <img src="{{ asset('storage/gallery/'.$gal->image) }}" class="w-100 h-100" style="object-fit: cover;">
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center text-muted py-3">Belum ada foto.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection