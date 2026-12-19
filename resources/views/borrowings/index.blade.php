
@extends('layouts.app')

@section('title', 'Borrowing Records | Library System')

@section('heading', 'Borrowing Records')

@section('content')

<div class="container-fluid p-0">

    <!-- Page Introduction -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #49343D;">
                Borrowing History
            </h4>
            <p class="text-muted mb-0" style="font-size: 14px;">
                Track borrowed books and manage returned books.
            </p>
        </div>

        <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
            + Borrow a Book
        </a>
    </div>


<!-- Borrowing Statistics -->
<div class="row g-3 mb-4">

    <!-- Total Borrowing Records -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width: 48px; height: 48px; background: #FCE8EF; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                    📚
                </div>
                <div>
                    <p class="text-muted mb-1" style="font-size: 13px;">Total Borrowing Records</p>
                    <h4 class="fw-bold mb-0">{{ $borrowings->count() }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Currently Borrowed -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width: 48px; height: 48px; background: #FFF3E5; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                    📖
                </div>
                <div>
                    <p class="text-muted mb-1" style="font-size: 13px;">Currently Borrowed</p>
                    <h4 class="fw-bold mb-0">
                        {{ $borrowings->whereNull('returned_at')->count() }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Returned Books -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width: 48px; height: 48px; background: #E8F5EB; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                    ✓
                </div>
                <div>
                    <p class="text-muted mb-1" style="font-size: 13px;">Returned Books</p>
                    <h4 class="fw-bold mb-0">
                        {{ $borrowings->whereNotNull('returned_at')->count() }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue Books -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width: 48px; height: 48px; background: #FCE1E7; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                    ⚠️
                </div>
                <div>
                    <p class="text-muted mb-1" style="font-size: 13px;">Overdue Books</p>
                    <h4 class="fw-bold mb-0">
                        {{ $borrowings->filter(function ($borrowing) {
                            return !$borrowing->returned_at && $borrowing->due_date->lt(today());
                        })->count() }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

</div>


    <!-- Borrowing Table -->
    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Borrowing List</h5>
                    <p class="text-muted mb-0" style="font-size: 13px;">
                        Complete list of borrowing transactions.
                    </p>
                </div>

                <div style="max-width: 280px; width: 100%;">
                    <input
                        type="text"
                        id="borrowingSearch"
                        class="form-control"
                        placeholder="Search records..."
                    >
                </div>
            </div>

            <div class="table-responsive">
                <table class="table" id="borrowingTable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Borrower</th>
                            <th>Book Title</th>
                            <th>Borrowed Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($borrowings as $borrowing)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <div class="fw-bold">
                                        {{ $borrowing->borrower_name }}
                                    </div>
                                    <small class="text-muted">
                                        ID: {{ $borrowing->borrower_id_number }}
                                    </small>
                                </td>

                                <td>
                                    {{ $borrowing->book->title ?? 'Book unavailable' }}
                                </td>

                                <td>
                                    {{ $borrowing->borrowed_at->format('M d, Y') }}
                                </td>

                                <td>
                                    {{ $borrowing->due_date->format('M d, Y') }}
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

                                <td class="text-center">
                                    @if(!$borrowing->returned_at)
                                        <form
                                            <form
                                                action="{{ route('borrowings.return', $borrowing->id) }}"
                                                method="POST"
                                                class="return-confirm-form">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn btn-sm btn-primary">
                                                Return Book
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted" style="font-size: 12px;">
                                            Returned on
                                            {{ $borrowing->returned_at->format('M d, Y') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div style="font-size: 40px;">📋</div>

                                    <h6 class="fw-bold mt-2">
                                        No borrowing records found
                                    </h6>

                                    <p class="text-muted mb-3" style="font-size: 13px;">
                                        No books have been borrowed yet.
                                    </p>

                                    <a href="{{ route('borrowings.create') }}"
                                       class="btn btn-primary btn-sm">
                                        + Borrow Your First Book
                                    </a>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="text-muted mt-3" style="font-size: 12px;">
                Showing {{ $borrowings->count() }} borrowing record(s)
            </div>

        </div>
    </div>

</div>

<!-- Search Function -->
<script>
    document.getElementById('borrowingSearch').addEventListener('keyup', function () {
        let searchValue = this.value.toLowerCase();
        let rows = document.querySelectorAll('#borrowingTable tbody tr');

        rows.forEach(function (row) {
            row.style.display = row.innerText.toLowerCase().includes(searchValue)
                ? ''
                : 'none';
        });
    });
</script>


<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.querySelectorAll('.return-confirm-form').forEach(function(form) {
        form.addEventListener('submit', function(event) {
            event.preventDefault();

            Swal.fire({
                title: 'Return this book?',
                text: 'Are you sure you want to mark this book as returned?',
                icon: 'question',

                showCancelButton: true,
                confirmButtonText: 'Yes, return book',
                cancelButtonText: 'Cancel',

                confirmButtonColor: '#AD536F',
                cancelButtonColor: '#E8C4D1',

                background: '#FFF7FA',
                color: '#49343D',

                customClass: {
                    popup: 'pink-popup',
                    title: 'pink-popup-title',
                    confirmButton: 'pink-confirm-btn',
                    cancelButton: 'pink-cancel-btn'
                },

                buttonsStyling: true,
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>

<style>
    .pink-popup {
        border-radius: 20px !important;
        padding: 30px !important;
        box-shadow: 0 15px 45px rgba(120, 70, 90, 0.15) !important;
        font-family: 'DM Sans', sans-serif !important;
    }

    .pink-popup-title {
        color: #49343D !important;
        font-weight: 800 !important;
    }

    .pink-confirm-btn,
    .pink-cancel-btn {
        border-radius: 9px !important;
        padding: 11px 20px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
    }
</style>


@endsection
