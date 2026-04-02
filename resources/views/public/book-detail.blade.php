@extends('public.layout')

@section('title', $book->title . ' - BookManager')

@section('content')
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('public.books') }}" class="text-decoration-none">Books</a></li>
                <li class="breadcrumb-item active">{{ $book->title }}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    @if($book->cover_image_url)
                        <img src="{{ $book->cover_image_url }}" class="card-img-top" alt="{{ $book->title }}" style="max-height: 420px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h2 class="fw-bold mb-1">{{ $book->title }}</h2>
                        <p class="text-muted mb-4">
                            by <a href="{{ route('public.authors.show', $book->author) }}" class="text-decoration-none fw-semibold">{{ $book->author->name }}</a>
                        </p>

                        <div class="row mb-4">
                            <div class="col-sm-4">
                                <small class="text-muted d-block">ISBN</small>
                                <span class="font-monospace">{{ $book->isbn }}</span>
                            </div>
                            <div class="col-sm-4">
                                <small class="text-muted d-block">Published</small>
                                <span>{{ $book->publish_date?->format('M d, Y') ?? 'Unknown' }}</span>
                            </div>
                            <div class="col-sm-4">
                                <small class="text-muted d-block">Added</small>
                                <span>{{ $book->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>

                        @if($book->description)
                            <hr>
                            <h5>Description</h5>
                            <p class="text-muted">{{ $book->description }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body text-center">
                        @if($book->author->profile_photo_url)
                            <img src="{{ $book->author->profile_photo_url }}" alt="{{ $book->author->name }}" class="rounded-circle mb-3" style="width: 64px; height: 64px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-person-fill fs-3 text-secondary"></i>
                            </div>
                        @endif
                        <h5>
                            <a href="{{ route('public.authors.show', $book->author) }}" class="text-decoration-none text-dark">{{ $book->author->name }}</a>
                        </h5>
                        @if($book->author->bio)
                            <p class="text-muted small">{{ Str::limit($book->author->bio, 120) }}</p>
                        @endif
                        <a href="{{ route('public.authors.show', $book->author) }}" class="btn btn-outline-primary btn-sm">View all books &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
