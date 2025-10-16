<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
    <style>
        body {
            background: #a1d9f6;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Navbar */
        .navbar {
            background: #87cefa;
            padding: 15px 40px;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }

        .navbar h2 {
            color: white;
            margin: 0;
        }

        /* Container */
        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.3);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            backdrop-filter: blur(10px);
        }

        h1 {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            font-weight: 700;
        }

        /* Grid */
        .book-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        /* Card Buku */
        .book-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 6px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .book-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .book-title {
            font-size: 1.3em;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        /* Genre warna berbeda */
        .genre {
            display: inline-block;
            color: white;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.9em;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .genre-fantasy {
            background: #ff6f91;
        }
        .genre-adventure {
            background: #4dabf7;
        }
        .genre-fiction {
            background: #7ed957;
        }
        .genre-mystery {
            background: #ffa94d;
        }
        .genre-romance {
            background: #f06595;
        }
        .genre-horror {
            background: #845ef7;
        }

        .author {
            color: #555;
            font-style: italic;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 5px;
        }

        .author::before {
            content: "✍️";
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>📚 BookStore</h2>
    </div>

    <div class="container">
        <h1>Daftar Buku</h1>

        <div class="book-list">
            @foreach ($books as $book)
                <div class="book-card">
                    <div class="book-title">{{ $book->title }}</div>

                    @php
                        // Menentukan kelas warna berdasarkan nama genre
                        $genreClass = strtolower(str_replace(' ', '-', $book->genre->name));
                    @endphp

                    <div class="genre genre-{{ $genreClass }}">{{ $book->genre->name }}</div>
                    <div class="author">{{ $book->author->name }}</div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>
