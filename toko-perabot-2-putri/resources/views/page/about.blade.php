@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="container flex-grow: 1">

    <h1 class="text-center mb-4">Tentang Website</h1>

    <div class="card mx-auto shadow-sm border-0" style="max-width: 700px;">
        <div class="card-body p-4">

            <h4 class="card-title text-center mb-3">
                Sistem Informasi - UNPAM
            </h4>

            <p class="card-text text-muted text-center">
                Website ini merupakan project latihan Laravel yang dibuat
                untuk menerapkan dasar-dasar pengembangan website.
            </p>

            <hr>

            <h5>Informasi Project</h5>

            <p>
                Website ini digunakan sebagai media untuk menampilkan
                profil mahasiswa dan beberapa project yang telah dikerjakan.
                Dalam pembuatannya, digunakan Laravel sebagai framework
                utama serta Blade dan Bootstrap untuk membangun tampilan website.
            </p>

            <h5 class="mt-4">Teknologi yang Digunakan</h5>

            <ul>
                <li><strong>Framework:</strong> Laravel</li>
                <li><strong>Template:</strong> Blade</li>
                <li><strong>CSS Framework:</strong> Bootstrap</li>
                <li><strong>Database:</strong> MySQL</li>
            </ul>
        </div>
    </div>

    <div class="text-center mt-4 mb-5">
        <a class="btn btn-primary" href="{{ url('/') }}">
            &larr; Kembali ke Home
        </a>
    </div>

</div>
@endsection