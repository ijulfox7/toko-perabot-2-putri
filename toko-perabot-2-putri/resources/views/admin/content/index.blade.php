@extends('admin.template') 
@section('title',$heading) 
@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Kelola {{$heading}}</h2>
    <a class="btn btn-success" href="{{$create}}">+ Tambah {{$heading}}</a>
</div>
<div class="card p-3 table-responsive">
    <table class="table">
<thead>
        <tr><th>No</th>
        <th>{{$field}}</th>
        <th>Gambar</th>
        <th>Aksi</th>
    </tr>
</thead>
<tbody>@forelse($items as $item)<tr>
    <td>{{$loop->iteration}}</td>
    <td>{{$item->$field}}</td>
    <td>@if($item->image)
        <img src="{{asset('storage/'.$item->image)}}" width="70">@endif</td>
        <td>
            <a class="btn btn-sm btn-warning" href="{{route($editRoute,$item)}}">Edit</a> 
        <form class="d-inline" method="POST" action="{{route($deleteRoute,$item)}}" onsubmit="return confirm('Hapus data?')">@csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
        </form>
    </td>
</tr>@empty<tr>
    <td colspan="4" class="text-center">Belum ada data.</td>
</tr>@endforelse</tbody>
</table>
</div>@endsection
