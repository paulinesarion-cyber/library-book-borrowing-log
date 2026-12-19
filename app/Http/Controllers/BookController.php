<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    // Display all books
    public function index()
    {
        $books = Book::latest()->get();

        return view('books.index', compact('books'));
    }

    // Show the add book form
    public function create()
    {
        return view('books.create');
    }

    // Save a new book
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|max:255|unique:books,isbn',
            'category' => 'required|string|max:255',
            'copies_available' => 'required|integer|min:0',
        ]);

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book added successfully!');
    }

    //show the view book details
    public function show(Book $book)
    {
        $book->load(['borrowings' => function ($query) {
            $query->latest();
        }]);

        return view('books.show', compact('book'));
    }

    // Show the edit book form
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // Update an existing book
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => [
                'required',
                'string',
                'max:255',
                Rule::unique('books', 'isbn')->ignore($book->id),
            ],
            'category' => 'required|string|max:255',
            'copies_available' => 'required|integer|min:0',
        ]);

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book updated successfully!');
    }

    // Delete a book
    public function destroy(Book $book)
{
    if ($book->borrowings()->exists()) {
        return redirect()->route('books.index')
            ->with('error', 'Cannot delete a book with borrowing records.');
    }

    $book->delete();

    return redirect()->route('books.index')
        ->with('success', 'Book deleted successfully!');
}

}
