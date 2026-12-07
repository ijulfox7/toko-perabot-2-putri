@extends('admin.template')
@section('title','Edit Project')
@section('content')

<div class="card border-0 shadow-sm"><div class="card-body">
<h2 class="h4 mb-4">Edit Project</h2>
<form action="{{ route('admin.projects.update',$project) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="mb-3">
    <label class="form-label">Judul Project</label>
    <input name="title" class="form-control" value="{{ old('title',$project->title) }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control" rows="4">{{ old('description',$project->description) }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Teknologi</label>
    <input name="teknologi" class="form-control" value="{{ old('teknologi',$project->teknologi) }}">
</div>
<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
        <option value="selesai" @selected(old('status',$project->status)==='selesai')>Selesai</option>
        <option value="In Progress" @selected(old('status',$project->status)==='In Progress')>In Progress</option>
    </select>
</div>
@if($project->images)
<div class="mb-3">
    <label class="form-label d-block">Gambar saat ini</label>
    <img src="{{ asset('storage/images/'.$project->images) }}" width="140" alt="">
</div>
@endif
<div class="mb-3">
    <label class="form-label">Ganti gambar (opsional)</label>
    <input type="file" name="images" class="form-control" accept="image/*">
</div>
<button class="btn btn-primary">Perbarui</button> <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Batal</a>
</form></div></div>
@endsection
