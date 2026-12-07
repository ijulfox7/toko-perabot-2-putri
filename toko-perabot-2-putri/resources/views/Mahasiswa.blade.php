@extends('layouts.app')

@section('title', 'Project')

@section('content')

<div class="container flex-grow: 1">

    <h2 class="fw-bold">Portofolio Project</h2>
    <p class="text-muted">
        Berikut adalah beberapa project yang telah saya kerjakan.
    </p>


<div class="row justify-content-center g-4">

    @foreach ($projects as $project)

    <div class="col-md-4">
        <div class="card">

            <img src="{{ asset('images/' . $project->images) }}"
                 alt="{{ $project->title }}"
                 class="card-img-top"
                 style="height: 200px; object-fit: cover;">

            <div class="card-body">

                <div class="mb-2">
                    <span class="badge {{ $project->status == 'selesai' ? 'bg-success' : 'bg-warning' }} mb-2">
                        {{ $project->status }}
                    </span>

                    <small class="text-muted">
                        Tech : {{ $project->teknologi }}
                    </small>
                </div>

                <h5 class="card-title">
                    {{ $project->title }}
                </h5>

                <p class="card-text">
                    {{ Str::limit($project->description, 100) }}
                </p>

            </div>

            <div class="card-footer bg-white border-0 pb-3">

                <div class="mb-2">
                    <small class="text-muted">
                        Tech : {{ $project->teknologi }}
                    </small>
                </div>

                <a href="{{ route('project.show', $project->id) }}"
                   class="btn btn-primary w-100">
                    Lihat Detail
                </a>

            </div>

        </div>
    </div>

    @endforeach
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection