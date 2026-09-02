<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Test Halaman Tampilan</title>
</head>
<body>
    <h1>Database Testing</h1>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Konten</th>
        </tr>

        @foreach($books as $book)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->content }}</td>
        </tr>
         @endforeach
    </table>
</body>
</html>