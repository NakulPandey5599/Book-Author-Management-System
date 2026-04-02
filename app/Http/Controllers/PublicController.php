<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $authors = Author::withCount('books')->latest()->take(6)->get();
        $books = Book::with('author')->latest()->take(6)->get();

        return view('public.home', compact('authors', 'books'));
    }

    public function books(): View
    {
        $books = Book::with('author')->latest()->paginate(12);

        return view('public.books', compact('books'));
    }

    public function showBook(Book $book): View
    {
        $book->load('author');

        return view('public.book-detail', compact('book'));
    }

    public function authors(): View
    {
        $authors = Author::withCount('books')->latest()->paginate(12);

        return view('public.authors', compact('authors'));
    }

    public function showAuthor(Author $author): View
    {
        $author->load('books');

        return view('public.author-detail', compact('author'));
    }
}
