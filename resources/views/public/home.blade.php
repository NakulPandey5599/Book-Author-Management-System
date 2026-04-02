@extends('public.layout')

@section('title', 'BookManager - Discover Books & Authors')

@section('content')
    <div class="hero text-white py-5 mb-5">
        <div class="container text-center py-4">
            <h1 class="display-4 fw-bold">Discover Books & Authors</h1>
            <p class="lead mt-3">Browse our collection of books and learn about your favorite authors.</p>
            <div class="mt-4">
                <a href="{{ route('public.books') }}" class="btn btn-light btn-lg me-2">
                    <i class="bi bi-journal-richtext"></i> Browse Books
                </a>
                <a href="{{ route('public.authors') }}" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-people"></i> View Authors
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        {{-- Latest Books --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Latest Books</h2>
            <a href="{{ route('public.books') }}" class="text-decoration-none">View all &rarr;</a>
        </div>
        <div class="row g-4 mb-5">
            @forelse($books as $book)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        @if($book->cover_image_url)
                            <img src="{{ $book->cover_image_url }}" class="card-img-top" alt="{{ $book->title }}" style="height: 220px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                                <i class="bi bi-book fs-1 text-secondary"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('public.books.show', $book) }}" class="text-decoration-none text-dark">{{ $book->title }}</a>
                            </h5>
                            <p class="text-muted small mb-2">
                                by <a href="{{ route('public.authors.show', $book->author) }}" class="text-decoration-none">{{ $book->author->name }}</a>
                            </p>
                            @if($book->description)
                                <p class="card-text text-muted small">{{ Str::limit($book->description, 100) }}</p>
                            @endif
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                            <small class="text-muted">
                                <i class="bi bi-upc-scan"></i> {{ $book->isbn }}
                                @if($book->publish_date)
                                    &middot; <i class="bi bi-calendar"></i> {{ $book->publish_date->format('Y') }}
                                @endif
                            </small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <p>No books available yet.</p>
                </div>
            @endforelse
        </div>

        {{-- Featured Authors --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Featured Authors</h2>
            <a href="{{ route('public.authors') }}" class="text-decoration-none">View all &rarr;</a>
        </div>
        <div class="row g-4 mb-5">
            @forelse($authors as $author)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            @if($author->profile_photo_url)
                                <img src="{{ $author->profile_photo_url }}" alt="{{ $author->name }}" class="rounded-circle mb-3" style="width: 64px; height: 64px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                                    <i class="bi bi-person-fill fs-3 text-secondary"></i>
                                </div>
                            @endif
                            <h5 class="card-title">
                                <a href="{{ route('public.authors.show', $author) }}" class="text-decoration-none text-dark">{{ $author->name }}</a>
                            </h5>
                            <span class="badge bg-primary">{{ $author->books_count }} {{ Str::plural('book', $author->books_count) }}</span>
                            @if($author->bio)
                                <p class="card-text text-muted small mt-2">{{ Str::limit($author->bio, 80) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <p>No authors available yet.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
