@extends('admin.template')
@section('title','Tambah Project')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<h2 class="h4 mb-4">Tambah Project</h2>
<form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="mb-3">
    <label class="form-label">Judul Project</label>
    <input name="title" class="form-control" value="{{ old('title') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Teknologi</label>
    <input name="teknologi" class="form-control" value="{{ old('teknologi') }}">
</div>
<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="selesai">Selesai</option>
        <option value="In Progress">In Progress</option>
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Gambar (maks. 2 MB)</label>
    <input type="file" name="images" class="form-control" accept="image/*">
</div>
<button class="btn btn-primary">Simpan</button> <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Batal</a>
</form></div></div>
@endsection
