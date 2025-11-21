<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Edit Produk</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Ada beberapa masalah dengan input Anda.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produk.update', $produk->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- Digunakan untuk method UPDATE pada RESTful API --}}

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Produk:</label>
            <input type="text" name="nama" value="{{ $produk->nama }}" class="form-control" placeholder="Nama Produk">
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi:</label>
            <textarea class="form-control" style="height:150px" name="deskripsi" placeholder="Deskripsi">{{ $produk->deskripsi }}</textarea>
        </div>

        <div class="mb-3">
            <label for="harga" class="form-label">Harga:</label>
            <input type="number" step="0.01" name="harga" value="{{ $produk->harga }}" class="form-control" placeholder="Harga">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a class="btn btn-secondary" href="{{ route('produk.index') }}"> Kembali</a>
    </form>
</div>

</body>
</html>
