<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all(); // Get all books from database
        return view('books', ['books' => $books]);
    }

    public function create(){
        return view('create-book');
    }

    public function store(Request $request){
        $request->validate([
            'title'=> 'required',
            'author'=> 'required',
        ]);

        Book::create([
            'title' => $request->title,
            'author' => $request->author
        ]);

        return redirect('/books');
    }
}
