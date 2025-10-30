<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f4f6;
            padding: 40px;
            margin: 0;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #1f2937;
            margin-bottom: 30px;
        }

        .add-book {
            display: block;
            width: fit-content;
            margin: 0 auto 30px auto;
            padding: 10px 20px;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
        }

        .add-book:hover {
            background-color: #1d4ed8;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        .book-item {
            background-color: #f9fafb;
            padding: 15px 20px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 15px;
            transition: background 0.3s ease;
        }

        .book-item:hover {
            background-color: #eef2ff;
        }

        .book-title {
            font-weight: bold;
            font-size: 18px;
            color: #1e40af;
        }

        .book-author {
            color: #4b5563;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Book List</h1>

        <a class="add-book" href="/books/create">➕ Add a New Book</a>

        <ul>
            @foreach ($books as $book)
                <li class="book-item">
                    <div class="book-title">{{ $book->title }}</div>
                    <div class="book-author">by {{ $book->author }}</div>
                </li>
            @endforeach
        </ul>
    </div>
</body>
</html>
