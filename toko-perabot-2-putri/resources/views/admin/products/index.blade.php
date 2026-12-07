@extends('admin.template') 
@section('title','Produk') 
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Produk</h2>
    <div>
        <a class="btn btn-danger" href="{{route('admin.products.pdf')}}">Cetak PDF</a> <a class="btn btn-success" href="{{route('admin.products.create')}}">+ Tambah Produk</a>
    </div>
</div>
<div class="card p-3 table-responsive">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $i)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>
                        @if($i->image)
                            <img src="{{asset('storage/'.$i->image)}}" width="65">
                        @endif
                    </td>
                    <td>{{$i->name}}</td>
                    <td>{{$i->category}}</td>
                    <td>Rp {{number_format($i->price,0,',','.')}}</td>
                    <td>{{$i->stock}}</td>
                    <td>
                        <a class="btn btn-sm btn-warning" href="{{route('admin.products.edit',$i)}}">Edit</a>
                        <form class="d-inline" method="POST" action="{{route('admin.products.destroy',$i)}}" onsubmit="return confirm('Hapus produk?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
