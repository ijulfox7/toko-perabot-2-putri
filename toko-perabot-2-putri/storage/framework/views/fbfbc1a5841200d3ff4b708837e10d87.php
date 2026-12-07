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
        <p>Tanggal cetak: <?php echo e(date('d-m-Y')); ?></p>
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
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($i->name); ?></td>
                        <td><?php echo e($i->category); ?></td>
                        <td>Rp <?php echo e(number_format($i->price,0,',','.')); ?></td>
                        <td><?php echo e($i->stock); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </body>
</html>