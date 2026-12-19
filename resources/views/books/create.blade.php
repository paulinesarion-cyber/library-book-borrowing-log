
@extends('layouts.app')

@section('title', 'Add New Book | Library System')

@section('heading', 'Add New Book')

@section('content')

<div class="card">
    <div class="card-body">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Book Information</h5>
            <p class="text-muted mb-0" style="font-size: 13px;">
                Fill in the details below to add a new book to your library.
            </p>
        </div>

        <form action="{{ route('books.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <!-- Book Title -->
                <div class="col-md-6">
                    <label class="form-label">Book Title *</label>
                    <input
                        type="text"
                        name="title"
                        class="form-control @error('title') is-invalid @enderror"
                        placeholder="Enter book title"
                        value="{{ old('title') }}"
                        required
                    >
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Author -->
                <div class="col-md-6">
                    <label class="form-label">Author *</label>
                    <input
                        type="text"
                        name="author"
                        class="form-control @error('author') is-invalid @enderror"
                        placeholder="Enter author's name"
                        value="{{ old('author') }}"
                        required
                    >
                    @error('author')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- ISBN -->
                <div class="col-md-6">
                    <label class="form-label">ISBN *</label>
                    <input
                        type="text"
                        name="isbn"
                        class="form-control @error('isbn') is-invalid @enderror"
                        placeholder="Enter ISBN number"
                        value="{{ old('isbn') }}"
                        required
                    >
                    @error('isbn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Category -->
                <div class="col-md-6">
                    <label class="form-label">Category *</label>
                    <input
                        type="text"
                        name="category"
                        class="form-control @error('category') is-invalid @enderror"
                        placeholder="e.g. Fiction, Science, History"
                        value="{{ old('category') }}"
                        required
                    >
                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Available Copies -->
                <div class="col-md-6">
                    <label class="form-label">Available Copies *</label>
                    <input
                        type="number"
                        name="copies_available"
                        class="form-control @error('copies_available') is-invalid @enderror"
                        placeholder="Enter number of copies"
                        value="{{ old('copies_available', 1) }}"
                        min="0"
                        required
                    >
                    @error('copies_available')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-4" style="border-color: #F1E2E8;">

            <!-- Form Buttons -->
            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('books.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    + Save Book
                </button>

            </div>

        </form>

    </div>
</div>

@endsection
