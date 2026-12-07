@extends('admin.template')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h2 class="mb-1">Dashboard Administrator</h2>
        <p class="text-muted mb-0">Ringkasan pengelolaan Toko Perabot 2 Putri.</p>
    </div>

    <div class="dashboard-stats mb-4">
        <div class="card">
            <div class="card-body">
                <div class="text-muted mb-2">Total Produk</div>
                <div class="stat-number fw-bold">{{ $products }}</div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="text-muted mb-2">Total Artikel</div>
                <div class="stat-number fw-bold">{{ $articles }}</div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="text-muted mb-2">Foto Galeri</div>
                <div class="stat-number fw-bold">{{ $galleries }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <h5 class="mb-2">Menu Pengelolaan</h5>
            <p class="text-muted mb-0">
                Gunakan menu di sebelah kiri untuk mengelola produk, artikel, galeri, dan profil toko.
            </p>
        </div>
    </div>
@endsection
