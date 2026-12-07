@extends ('admin.template')
@section('title','halaman Home')
@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Halaman Kelola Project</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.projects.pdf') }}" class="btn btn-danger" target="_blank">Cetak PDF</a>
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">Tambah Data</a>
            </div>
        </div>
        {{-- P8 Penambahan alert sukses (sudah ditangani di template layout) --}}

        <table class="table table-bordered w-100" id="tb_project">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Teknologi</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($projects as $index => $project)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if ($project->images)
                                <img src="{{ asset('images/' . $project->images) }}" alt="{{ $project->title }}" class="img-thumbnail" style="max-width: 100px; max-height: 100px; object-fit: cover;">
                            @else
                                <span>Tidak ada gambar</span>
                            @endif
                        </td>
                        <td>{{ $project->title }}</td>
                        <td>{{ $project->description }}</td>
                        <td>{{ $project->teknologi }}</td>
                        <td>
                            <span class="badge {{ strtolower($project->status) == 'selesai' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $project->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus project ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('#tb_project').DataTable();
    });
</script>
@endpush