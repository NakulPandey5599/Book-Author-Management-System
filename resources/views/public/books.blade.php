@extends('public.layout')

@section('title', 'All Books - BookManager')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold mb-4"><i class="bi bi-journal-richtext"></i> All Books</h2>

        <div class="row g-4">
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
                                <p class="card-text text-muted small">{{ Str::limit($book->description, 120) }}</p>
                            @endif
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                            <small class="text-muted">
                                <i class="bi bi-upc-scan"></i> {{ $book->isbn }}
                                @if($book->publish_date)
                                    &middot; <i class="bi bi-calendar"></i> {{ $book->publish_date->format('M d, Y') }}
                                @endif
                            </small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-journal-x fs-1"></i>
                    <p class="mt-2">No books available yet.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $books->links() }}</div>
    </div>
@endsection
