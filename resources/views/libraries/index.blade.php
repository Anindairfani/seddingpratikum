<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Perpustakaan</title>

    <!-- Tambahkan Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .library-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            padding: 20px;
        }

        .library-card h2 {
            color: #121313ff;
        }

        .book-list li {
            padding: 5px 0;
        }

        .title {
            font-weight: 700;
            color: #333;
        }
    </style>
</head>

<body>
    <div class="container py-4">
        <h1 class="mb-4 text-center text-primary fw-bold">📚 Daftar Perpustakaan</h1>

        <div class="row">
            @foreach($libraries as $library)
            <div class="col-md-6">
                <div class="library-card">
                    <h2>{{ $library->nama_perpustakaan }}</h2>
                    <p><strong>Alamat:</strong> {{ $library->alamat }}</p>

                    <h5 class="mt-3 mb-2">Daftar Buku:</h5>
                    <ul class="book-list">
                        @foreach($library->bukus as $book)
                        <li>
                            <span class="title">{{ $book->judul }}</span>
                            — {{ $book->pengarang }}
                            <small class="text-muted">({{ $book->tahun_terbit }})</small>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</body>

</html>