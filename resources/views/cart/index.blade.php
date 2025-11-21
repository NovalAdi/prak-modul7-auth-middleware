<!DOCTYPE html>
<html>
<head>
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row">
        <div class="col-lg-12">
            <h2 class="mb-4">Keranjang Belanja Anda</h2>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (empty($cart))
                <div class="alert alert-info">Keranjang Anda kosong.</div>
                <a href="{{ route('produk.index') }}" class="btn btn-primary">Lanjut Belanja</a>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Kuantitas</th>
                                <th>Subtotal</th>
                                <th width="100px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $id => $item)
                                <tr data-id="{{ $id }}">
                                    <td>{{ $item['nama'] }}</td>
                                    <td>Rp{{ number_format($item['harga'], 2, ',', '.') }}</td>

                                    {{-- Form untuk Update Kuantitas --}}
                                    <td>
                                        <form action="{{ route('cart.update') }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <input type="number"
                                                   name="quantity"
                                                   value="{{ $item['quantity'] }}"
                                                   class="form-control quantity update-cart"
                                                   min="1"
                                                   onchange="this.form.submit()"
                                                   style="width: 70px; display: inline-block;">
                                        </form>
                                    </td>

                                    <td>Rp{{ number_format($item['harga'] * $item['quantity'], 2, ',', '.') }}</td>

                                    {{-- Form untuk Hapus Item --}}
                                    <td>
                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit" class="btn btn-danger btn-sm remove-item"
                                                    onclick="return confirm('Hapus item ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total Harga:</strong></td>
                                <td><strong>Rp{{ number_format($total, 2, ',', '.') }}</strong></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('produk.index') }}" class="btn btn-primary">Lanjut Belanja</a>
                    <button class="btn btn-success">Checkout</button>
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>
