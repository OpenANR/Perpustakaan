<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Buku - {{ $book->title }}</title>
    <style>
        body { font-family: sans-serif; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .content { width: 100%; margin-top: 20px; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .table th { background-color: #f4f4f4; width: 30%; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; color: #fff; }
        .available { background-color: #28a745; }
        .borrowed { background-color: #dc3545; }
        .cover { text-align: center; margin-top: 15px; }
        .cover img { max-width: 200px; height: auto; border-radius: 8px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>DETAIL INFORMASI BUKU</h2>
        <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table class="table">
        <tr>
            <th>ID Buku</th>
            <td>#{{ $book->id }}</td>
        </tr>
        <tr>
            <th>Judul Buku</th>
            <td><strong>{{ $book->title }}</strong></td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                @if($book->status === 'tersedia')
                    <span class="badge available">Tersedia</span>
                @else
                    <span class="badge borrowed">Dipinjam</span>
                @endif
            </td>
        </tr>
        <tr>
            <th>Deskripsi</th>
            <td>{{ $book->description ?? 'Tidak ada deskripsi.' }}</td>
        </tr>
        <tr>
            <th>Tanggal Ditambahkan</th>
            <td>{{ $book->created_at ? $book->created_at->format('d F Y') : '-' }}</td>
        </tr>
    </table>

    @if($book->cover_image)
        <div class="cover">
            <h3>Sampul Buku:</h3>
            {{-- Menggunakan public_path agar DomPDF dapat membaca file gambar lokal --}}
            <img src="{{ public_path('storage/' . $book->cover_image) }}" alt="Cover Buku">
        </div>
    @endif

</body>
</html>