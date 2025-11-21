<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <h2>Daftar Produk</h2>

        {{-- 2. Penjual dapat menambah produk --}}
        @auth('seller')
            <div class="mb-3">
                <a class="btn btn-success" href="{{ route('produk.create') }}"> Tambah Produk Baru</a>
            </div>
        @endauth

        {{-- 3. Pembeli hanya dapat melihat produk dan memasukan produk ke dalam keranjang belanja. --}}
        @auth('buyer')
            <div class="mb-3">
                <a class="btn btn-info" href="{{ route('cart.index') }}">Halaman Cart</a>
            </div>
        @endauth

        @if ($message = Session::get('success'))
            <div class="alert alert-success">{{ $message }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>

                    {{-- Hanya tampilkan kolom 'Add to Cart' jika buyer login --}}
                    @auth('buyer')
                        <th>Add to Cart</th>
                    @endauth

                    {{-- Tampilkan kolom 'Aksi' jika Admin atau Seller login --}}
                    @if (Auth::guard('admin')->check() || Auth::guard('seller')->check())
                        <th width="280px">Aksi</th>
                    @endif

                </tr>
            </thead>
            <tbody>
                @foreach ($produks as $produk)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $produk->nama }}</td>
                        <td>{{ Str::limit($produk->deskripsi, 50) }}</td>
                        <td>Rp{{ number_format($produk->harga, 2, ',', '.') }}</td>

                        {{-- 3. Pembeli: Hanya dapat memasukan produk ke dalam keranjang belanja --}}
                        @auth('buyer')
                            <td>
                                <form action="{{ route('cart.add', $produk->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">Add to Cart</button>
                                </form>
                            </td>
                        @endauth

                        {{-- 1. Admin & 2. Penjual: Area Aksi (Edit & Delete) --}}
                        @if (Auth::guard('admin')->check() || Auth::guard('seller')->check())
                            <td>
                                {{-- Aksi Edit hanya untuk Admin & Penjual --}}
                                <form action="{{ route('produk.destroy', $produk->id) }}" method="POST">
                                    <a class="btn btn-primary btn-sm"
                                        href="{{ route('produk.edit', $produk->id) }}">Edit</a>

                                    {{-- 1. Admin: Dapat menghapus produk --}}
                                    @auth('admin')
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Delete</button>
                                    @endauth
                                    {{-- Catatan: Seller tidak diberi tombol DELETE --}}
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
        <form action="{{ route('logout') }}" method="post" class="mt-3">
            @csrf
            <input type="hidden" name="role"
                value="{{ Auth::guard('admin')->check() ? 'admin' : (Auth::guard('seller')->check() ? 'seller' : 'buyer') }}">
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>

</body>

</html>
