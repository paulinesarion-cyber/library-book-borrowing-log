
@extends('layouts.app')

@section('title', 'Borrow a Book | Library System')

@section('heading', 'Borrow a Book')

@section('content')

<div class="card">
    <div class="card-body">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Borrowing Information</h5>
            <p class="text-muted mb-0" style="font-size: 13px;">
                Enter the borrower's details and select the book to be borrowed.
            </p>
        </div>

        @if($books->isEmpty())
            <div class="text-center py-5">
                <div style="font-size: 45px;">📚</div>

                <h5 class="fw-bold mt-3">No Available Books</h5>

                <p class="text-muted" style="font-size: 13px;">
                    There are currently no books available for borrowing.
                </p>

                <a href="{{ route('books.index') }}" class="btn btn-primary">
                    Go to Book Management
                </a>
            </div>
        @else

            <form action="{{ route('borrowings.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <!-- Select Book -->
                    <div class="col-md-12">
                        <label class="form-label">Select Book *</label>

                        <select
                            name="book_id"
                            class="form-select @error('book_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Choose a book</option>

                            @foreach($books as $book)
                                <option
                                    value="{{ $book->id }}"
                                    {{ old('book_id') == $book->id ? 'selected' : '' }}
                                >
                                    {{ $book->title }} — {{ $book->author }}
                                    ({{ $book->copies_available }} available)
                                </option>
                            @endforeach
                        </select>

                        @error('book_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Borrower Name -->
                    <div class="col-md-6">
                        <label class="form-label">Borrower Name *</label>

                        <input
                            type="text"
                            name="borrower_name"
                            class="form-control @error('borrower_name') is-invalid @enderror"
                            placeholder="Enter full name"
                            value="{{ old('borrower_name') }}"
                            required
                        >

                        @error('borrower_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Borrower ID -->
                    <div class="col-md-6">
                        <label class="form-label">Borrower ID Number *</label>

                        <input
                            type="text"
                            name="borrower_id_number"
                            class="form-control @error('borrower_id_number') is-invalid @enderror"
                            placeholder="Enter student or ID number"
                            value="{{ old('borrower_id_number') }}"
                            required
                        >

                        @error('borrower_id_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Due Date -->
                    <div class="col-md-6">
                        <label class="form-label">Due Date *</label>

                        <input
                            type="date"
                            name="due_date"
                            class="form-control @error('due_date') is-invalid @enderror"
                            value="{{ old('due_date') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                        >

                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4" style="border-color: #F1E2E8;">

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Confirm Borrowing
                    </button>

                </div>

            </form>

        @endif

    </div>
</div>

@endsection
