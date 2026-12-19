<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    // Display all borrowing records
    public function index()
    {
        $borrowings = Borrowing::with('book')
            ->latest()
            ->get();

        return view('borrowings.index', compact('borrowings'));
    }

    // Show the borrowing form
    public function create()
    {
        $books = Book::where('copies_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('books'));
    }

    // Process a book borrowing
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_id_number' => 'required|string|max:255',
            'due_date' => 'required|date|after:today',
        ]);

        DB::transaction(function () use ($validated) {
            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->copies_available < 1) {
                throw new \RuntimeException('No available copies of this book.');
            }

            $book->decrement('copies_available');

            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => $validated['borrower_name'],
                'borrower_id_number' => $validated['borrower_id_number'],
                'due_date' => $validated['due_date'],
            ]);
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Book borrowed successfully!');
    }

    // Process a book return
    public function returnBook(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {
            $borrowing = Borrowing::whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($borrowing->returned_at !== null) {
                return;
            }

            $borrowing->update([
                'returned_at' => now()->toDateString(),
            ]);

            $borrowing->book()->increment('copies_available');
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Book returned successfully!');
    }
}
