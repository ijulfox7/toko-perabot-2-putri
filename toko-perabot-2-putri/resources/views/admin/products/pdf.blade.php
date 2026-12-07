<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <style>
            body {
                font-family: sans-serif;
                font-size:12px
            }
            h2 {
                text-align:center
            }
            table {
                width:100%;
                border-collapse:collapse
            }
            th, td {
                border:1px solid #555;
                padding:7px
            }
            th {
                background:#eee
            }
        </style>
    </head>
    <body>
        <h2>LAPORAN PRODUK TOKO PERABOT 2 PUTRI</h2>
        <p>Tanggal cetak: {{date('d-m-Y')}}</p>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $i)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$i->name}}</td>
                        <td>{{$i->category}}</td>
                        <td>Rp {{number_format($i->price,0,',','.')}}</td>
                        <td>{{$i->stock}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>
