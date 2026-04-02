@extends('public.layout')

@section('title', $author->name . ' - BookManager')

@section('content')
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('public.authors') }}" class="text-decoration-none">Authors</a></li>
                <li class="breadcrumb-item active">{{ $author->name }}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-body text-center">
                        @if($author->profile_photo_url)
                            <img src="{{ $author->profile_photo_url }}" alt="{{ $author->name }}" class="rounded-circle mb-3" style="width: 80px; height: 80px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-person-fill fs-1 text-secondary"></i>
                            </div>
                        @endif
                        <h3 class="fw-bold">{{ $author->name }}</h3>
                        @if($author->birth_date)
                            <p class="text-muted mb-2">
                                <i class="bi bi-calendar"></i> Born: {{ $author->birth_date->format('M d, Y') }}
                            </p>
                        @endif
                        <span class="badge bg-primary">{{ $author->books->count() }} {{ Str::plural('book', $author->books->count()) }}</span>
                        @if($author->bio)
                            <hr>
                            <p class="text-muted small text-start">{{ $author->bio }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <h4 class="fw-bold mb-4">Books by {{ $author->name }}</h4>

                @forelse($author->books as $book)
                    <div class="card mb-3">
                        <div class="card-body">
                            @if($book->cover_image_url)
                                <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="mb-3 rounded w-100" style="max-height: 220px; object-fit: cover;">
                            @endif
                            <h5>
                                <a href="{{ route('public.books.show', $book) }}" class="text-decoration-none text-dark">{{ $book->title }}</a>
                            </h5>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-upc-scan"></i> {{ $book->isbn }}
                                @if($book->publish_date)
                                    &middot; <i class="bi bi-calendar"></i> {{ $book->publish_date->format('M d, Y') }}
                                @endif
                            </p>
                            @if($book->description)
                                <p class="text-muted small mb-0">{{ Str::limit($book->description, 150) }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="card">
                        <div class="card-body text-center text-muted py-4">
                            No books available for this author yet.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
