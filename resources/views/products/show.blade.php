<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: lightgray">

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h3 class="text-center my-4">Detail Produk</h3>
                <h5 class="text-center">DIKA MASIH LAGI BELAJAR DASAR LARAVEL</h5>
                <hr>

                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">

                        <div class="text-center mb-3">
                            <img src="{{ asset('/storage/products/'.$product->image) }}" class="rounded" style="width: 250px">
                        </div>

                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 20%">Judul</th>
                                <td>{{ $product->title }}</td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>{{ $product->description }}</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>{{ "Rp " . number_format($product->price,2,',','.') }}</td>
                            </tr>
                            <tr>
                                <th>Stok</th>
                                <td>{{ $product->stock }}</td>
                            </tr>
                        </table>

                        <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>