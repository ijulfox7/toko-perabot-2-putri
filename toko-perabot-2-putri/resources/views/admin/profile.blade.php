@extends('admin.template') @section('title','Profil Toko') @section('content')
<div class="card p-4">
    <h2>Profil Perusahaan</h2>
    <form method="POST" action="{{route('admin.profile.update')}}" 
    enctype="multipart/form-data">@csrf @method('PUT')
@foreach([
'name'=>'Nama toko',
'tagline'=>'Slogan',
'phone'=>'Nomor telepon',
'email'=>'Email'] as $key=>$label)
<div class="mb-3">
    <label class="form-label">{{$label}}</label>
    <input class="form-control" name="{{$key}}" value="{{old($key,$profile->$key)}}" @if($key==='name')required @endif>
</div>@endforeach
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea class="form-control" name="description" rows="5" required>{{old('description',$profile->description)}}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Alamat</label>
    <textarea class="form-control" name="address">{{old('address',$profile->address)}}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Logo toko</label>
    <input type="file" class="form-control" name="logo" accept="image/*">
    @if($profile->logo)
        <img src="{{asset('storage/'.$profile->logo)}}" width="100" class="mt-2">
    @endif
</div>
<button class="btn btn-success">Simpan Profil</button>
</form>
</div>
@endsection
