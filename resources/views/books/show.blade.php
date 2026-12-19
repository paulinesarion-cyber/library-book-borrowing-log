
@extends('layouts.app')

@section('title', 'Book Details | Library System')

@section('heading', 'Book Details')

@section('content')

<!-- Book Information -->
<div class="card mb-4">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Book Information</h5>
                <p class="text-muted mb-0" style="font-size: 13px;">
                    Complete information about this book.
                </p>
            </div>

            <a href="{{ route('books.index') }}"
               class="btn btn-outline-secondary btn-sm">
                ← Back to Books
            </a>
        </div>

        <div class="row g-4">

            <div class="col-md-8">
                <p class="text-muted mb-1" style="font-size: 13px;">Book Title</p>
                <h4 class="fw-bold">{{ $book->title }}</h4>

                <div class="row g-3 mt-2">

                    <div class="col-md-6">
                        <p class="text-muted mb-1" style="font-size: 13px;">Author</p>
                        <h6 class="fw-semibold">{{ $book->author }}</h6>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted mb-1" style="font-size: 13px;">ISBN</p>
                        <h6 class="fw-semibold">{{ $book->isbn }}</h6>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted mb-1" style="font-size: 13px;">Category</p>
                        <h6 class="fw-semibold">{{ $book->category }}</h6>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted mb-1" style="font-size: 13px;">Available Copies</p>
                        <h6 class="fw-semibold">{{ $book->copies_available }}</h6>
                    </div>

                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 rounded-4 text-center"
                     style="background: #FFF1F5;">

                    <div style="font-size: 45px;">📚</div>

                    <p class="text-muted mb-1" style="font-size: 13px;">
                        Total Borrowing Records
                    </p>

                    <h2 class="fw-bold mb-0" style="color: #AD536F;">
                        {{ $book->borrowings->count() }}
                    </h2>

                </div>
            </div>

        </div>

        <hr style="border-color: #F1E2E8;">

        <div class="d-flex justify-content-end">
            <a href="{{ route('books.edit', $book->id) }}"
               class="btn btn-primary">
                Edit Book Information
            </a>
        </div>

    </div>
</div>


<!-- Borrowing History -->
<div class="card">
    <div class="card-body p-4">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Borrowing History</h5>
            <p class="text-muted mb-0" style="font-size: 13px;">
                Records of borrowers who have borrowed this book.
            </p>
        </div>

        @if($book->borrowings->isEmpty())

            <div class="text-center py-5">
                <div style="font-size: 45px;">📖</div>

                <h6 class="fw-bold mt-3">No Borrowing History</h6>

                <p class="text-muted mb-0" style="font-size: 13px;">
                    This book has not been borrowed yet.
                </p>
            </div>

        @else

            <div class="table-responsive">
                <table class="table align-middle">

                    <thead style="background: #FCE8EF;">
                        <tr>
                            <th>Borrower</th>
                            <th>ID Number</th>
                            <th>Date Borrowed</th>
                            <th>Due Date</th>
                            <th>Returned Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($book->borrowings as $borrowing)

                            <tr>
                                <td class="fw-semibold">
                                    {{ $borrowing->borrower_name }}
                                </td>

                                <td>
                                    {{ $borrowing->borrower_id_number }}
                                </td>

                                <td>
                                    {{ $borrowing->borrowed_at->format('M d, Y') }}
                                </td>

                                <td>
                                    {{ $borrowing->due_date->format('M d, Y') }}
                                </td>

                                <td>
                                    {{ $borrowing->returned_at
                                        ? $borrowing->returned_at->format('M d, Y')
                                        : '—' }}
                                </td>

                                <td>
                                    @if($borrowing->returned_at)
                                        <span class="badge rounded-pill"
                                              style="background: #E8F5EB; color: #477A52;">
                                            ✓ Returned
                                        </span>

                                    @elseif($borrowing->due_date->lt(today()))
                                        <span class="badge rounded-pill"
                                              style="background: #FCE1E7; color: #AD536F;">
                                            ⚠ Overdue
                                        </span>

                                    @else
                                        <span class="badge rounded-pill"
                                              style="background: #FFF3E5; color: #A66B25;">
                                            ● Borrowed
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

        @endif

    </div>
</div>

@endsection
