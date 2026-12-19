
@extends('layouts.app')

@section('title', 'Book Management | Library System')

@section('heading', 'Book Management')

@section('content')

<div class="container-fluid p-0">

    <!-- Page Introduction -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #49343D;">
                Library Books
            </h4>
            <p class="text-muted mb-0" style="font-size: 14px;">
                Manage and organize your library collection.
            </p>
        </div>

        <a href="{{ route('books.create') }}" class="btn btn-primary">
            + Add New Book
        </a>
    </div>

    <!-- Book Statistics -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div style="
                        width: 48px;
                        height: 48px;
                        background: #FCE8EF;
                        border-radius: 12px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 22px;">
                        📚
                    </div>

                    <div>
                        <p class="text-muted mb-1" style="font-size: 12px;">
                            Total Book Titles
                        </p>
                        <h4 class="fw-bold mb-0">
                            {{ $books->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div style="
                        width: 48px;
                        height: 48px;
                        background: #FCE8EF;
                        border-radius: 12px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 22px;">
                        📖
                    </div>

                    <div>
                        <p class="text-muted mb-1" style="font-size: 12px;">
                            Available Copies
                        </p>
                        <h4 class="fw-bold mb-0">
                            {{ $books->sum('copies_available') }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Books Table -->
    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Book Collection</h5>
                    <p class="text-muted mb-0" style="font-size: 13px;">
                        List of all registered books.
                    </p>
                </div>

                <div style="max-width: 280px; width: 100%;">
                    <input
                        type="text"
                        id="bookSearch"
                        class="form-control"
                        placeholder="Search books..."
                    >
                </div>
            </div>

            <div class="table-responsive">
                <table class="table" id="booksTable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Book Details</th>
                            <th>ISBN</th>
                            <th>Category</th>
                            <th>Available Copies</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($books as $book)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <div class="fw-bold" style="color: #49343D;">
                                        {{ $book->title }}
                                    </div>
                                    <small class="text-muted">
                                        by {{ $book->author }}
                                    </small>
                                </td>

                                <td>{{ $book->isbn }}</td>

                                <td>
                                    <span style="
                                        background: #FCE8EF;
                                        color: #AD536F;
                                        padding: 5px 10px;
                                        border-radius: 20px;
                                        font-size: 11px;
                                        font-weight: 700;">
                                        {{ $book->category }}
                                    </span>
                                </td>

                                <td>
                                    @if($book->copies_available > 0)
                                        <span class="badge rounded-pill"
                                            style="background: #E8F5EB; color: #477A52;">
                                            {{ $book->copies_available }} Available
                                        </span>
                                    @else
                                        <span class="badge rounded-pill"
                                            style="background: #FCE8EF; color: #AD536F;">
                                            Out of Stock
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex gap-2">

                                        <a href="{{ route('books.edit', $book->id) }}"
                                        class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>

                                        <form action="{{ route('books.destroy', $book->id) }}"
                                            method="POST"
                                            class="delete-book-form">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Delete
                                            </button>
                                        </form>

                                        <a href="{{ route('books.show', $book->id) }}"
                                            class="btn btn-sm btn-outline-secondary">
                                                View
                                        </a>

                                    </div>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div style="font-size: 40px;">📚</div>

                                    <h6 class="fw-bold mt-2">
                                        No books found
                                    </h6>

                                    <p class="text-muted mb-3" style="font-size: 13px;">
                                        Your library collection is currently empty.
                                    </p>

                                    <a href="{{ route('books.create') }}"
                                       class="btn btn-primary btn-sm">
                                        + Add Your First Book
                                    </a>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="text-muted mt-3" style="font-size: 12px;">
                Showing {{ $books->count() }} book(s)
            </div>

        </div>
    </div>

</div>


<!-- SweetAlert2 Library -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Table Search -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const bookSearch = document.getElementById('bookSearch');

    if (bookSearch) {
        bookSearch.addEventListener('keyup', function () {
            let searchValue = this.value.toLowerCase();
            let rows = document.querySelectorAll('#booksTable tbody tr');

            rows.forEach(function (row) {
                row.style.display = row.innerText.toLowerCase().includes(searchValue)
                    ? ''
                    : 'none';
            });
        });
    }

    // Delete Book Confirmation
    document.querySelectorAll('.delete-book-form').forEach(function(form) {

        form.addEventListener('submit', function(event) {
            event.preventDefault();

            Swal.fire({
                title: 'Delete this book?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#AD536F',
                cancelButtonColor: '#E8C4D1',
                background: '#FFF7FA',
                color: '#49343D',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });

    });

});
</script>

@endsection
