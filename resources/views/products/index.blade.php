<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .menu { margin-bottom: 20px; }
        .menu a { margin-right: 15px; text-decoration: none; padding: 5px 10px; background: #007bff; color: white; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="menu">
        <a href="/products">Semua Produk</a>
        <a href="/products/top">5 Produk Termahal</a>
        <a href="/products/promo">Produk Promo</a>
        <a href="/categories">Jumlah per Kategori</a>
    </div>

    <h2>Semua Produk</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->name ?? '-' }}</td>
            <td>Rp {{ number_format($product->price) }}</td>
            <td>{{ $product->stock }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>