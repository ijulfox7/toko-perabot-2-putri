@extends('admin.template') 
@section('title',$heading) 
@section('content')

<div class="card p-4">
    <h2>{{ $item->exists?'Edit':'Tambah' }} {{$heading}}</h2>
    <form method="POST" action="{{$action}}" enctype="multipart/form-data">@csrf @if($method==='PUT')@method('PUT')@endif
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input name="title" class="form-control" value="{{old('title',$item->title)}}" required>
        </div>
        @if($type==='article')
            <div class="mb-3">
                <label class="form-label">Isi artikel</label>
                <textarea name="content" rows="8" class="form-control" required>{{old('content',$item->content)}}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal publikasi</label>
                <input type="date" name="published_at" class="form-control" value="{{old('published_at',$item->published_at?->format('Y-m-d'))}}">
            </div>
        @else
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control">{{old('description',$item->description)}}</textarea>
            </div>
        @endif
        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <input type="file" name="image" class="form-control" accept="image/*" @if($type==='gallery'&&!$item->exists) required @endif>
            @if($item->image)
                <img class="mt-2" src="{{asset('storage/'.$item->image)}}" width="100">
            @endif
        </div>
        <button class="btn btn-success">Simpan</button>
        <a class="btn btn-secondary" href="{{url()->previous()}}">Kembali</a>
    </form>
</div>
@endsection
