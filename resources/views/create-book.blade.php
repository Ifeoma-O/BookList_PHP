<!DOCTYPE html>
<html>
    <head>
        <title>Add a Book</title>
        <style>
            body{
                font-family: Arial, sans-serif;
                background-color: #f1f5f9;
                margin: 0;
                padding: 40px;
                display: flex;
                justify-content: center;
            }

            .form-container{
                background: white;
                padding: 30px 40px;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                width: 100%;
                max-width: 400px;
            }

            h1{
                text-align: center;
                margin-bottom: 20px;
                color: #1e7c8aff;
            }

            label{
                display: block;
                margin-bottom: 5px;
                color: #112427ff;
            }

            input[type="text"]{
                width: 100%;
                padding: 10px;
                margin-bottom: 20px;
                border: 1px solid #d1d5db;
                font-size: 14px;
            }

            button{
                width: 100%;
                background-color: #25b6ebff;
                color: white;
                border: none;
                padding: 12px;
                font-size: 16px;
                border-radius: 6px;
                cursor: pointer;
            }

            button:hover {
                background-color: #d86b1dff;
            }

             .errors {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            }

            a {
                display: block;
                text-align: center;
                margin-top: 20px;
                color: #2563eb;
                text-decoration: none;
            }

            a:hover {
                text-decoration: underline;
            }    

        </style>
    </head>
    <body>
        <div class="form-container">
            <h1>📘 Add a New Book</h1>

            <!-- Show validation errors -->
            @if ($errors->any())
                <div class="errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            
            @endif

            <form action="/books" method="POST">
                @csrf
                <label for="title">Title:</label><br>
                <input type="text" name="title" placeholder="e.g. Things Fall Apart"> <br><br>

                <label for="author">Author:</label><br>
                <input type="text" name="author" placeholder="e.g. Chinua Achebe"><br><br>

                <button type="submit">Save Book 💾</button>
            </form>
            
            <p><a href="/books">← Back to Book List</a></p>
        </div>
    </body>
</html>