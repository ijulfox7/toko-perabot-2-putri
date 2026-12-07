@extends('admin.template')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div><h2 class="mb-1">Dashboard Project</h2><p class="text-muted mb-0">Ringkasan portfolio project.</p></div>
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">+ Tambah Project</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted">Total Project</div>
                <div class="fs-2 fw-bold">{{ $projects->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted">Selesai</div>
                <div class="fs-2 fw-bold">{{ $projects->where('status','selesai')->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="text-muted">Dalam Proses</div>
                <div class="fs-2 fw-bold">{{ $projects->where('status','In Progress')->count() }}</div>
            </div>
        </div>
    </div>
</div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <h5 class="mb-3">Daftar Project</h5>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
        <thead class="table-dark"><tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Teknologi</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
        <tbody>
        @forelse($projects as $project)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>@if($project->images)<img src="{{ asset('storage/images/'.$project->images) }}" width="70" height="50" style="object-fit:cover" alt="">@else-@endif</td>
                <td>{{ $project->title }}</td>
                <td>{{ $project->teknologi ?: '-' }}</td>
                <td><span class="badge {{ $project->status === 'selesai' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $project->status }}</span></td>
                <td class="text-nowrap">
                    <a href="{{ route('admin.projects.edit',$project) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.projects.destroy',$project) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus project ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
                </td>
            </tr>
        @empty <tr><td colspan="6" class="text-center text-muted">Belum ada project. Tambahkan project pertama.</td></tr> @endforelse
        </tbody>
    </table></div>
</div></div>
@endsection
