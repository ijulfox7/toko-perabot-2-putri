@extends('admin.template') 
@section('title','Form Produk') 
@section('content')

<div class="card p-4">
    <h2>{{ $item->exists?'Edit':'Tambah' }} Produk</h2>
    <form method="POST" action="{{$action}}" enctype="multipart/form-data">@csrf @if($method==='PUT')@method('PUT')@endif
        <div class="mb-3">
            <label class="form-label">Nama produk</label>
            <input class="form-control" name="name" value="{{old('name',$item->name)}}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select class="form-select" name="category" required>
                @foreach(['Peralatan Kebersihan','Peralatan Dapur','Elektronik Rumah Tangga','Perabot Rumah','Lainnya'] as $cat)
                    <option @selected(old('category',$item->category)===$cat)>{{$cat}}</option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" min="0" class="form-control" name="price" value="{{old('price',$item->price)}}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Stok</label>
                <input type="number" min="0" class="form-control" name="stock" value="{{old('stock',$item->stock??0)}}" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea class="form-control" rows="4" name="description">{{old('description',$item->description)}}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Foto produk</label>
            <input type="file" class="form-control" name="image" accept="image/*">
            @if($item->image)
                <img class="mt-2" src="{{asset('storage/'.$item->image)}}" width="100">
            @endif
        </div>
        <button class("btn btn-success">Simpan</button> 
        <a class("btn btn-secondary") href="{{route('admin.products.index')}}">Kembali</a>
    </form>
</div>@endsection
