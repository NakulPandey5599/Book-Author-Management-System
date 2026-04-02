@extends('public.layout')

@section('title', 'All Authors - BookManager')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold mb-4"><i class="bi bi-people"></i> All Authors</h2>

        <div class="row g-4">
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
                            @if($author->birth_date)
                                <p class="text-muted small mt-2 mb-0">
                                    <i class="bi bi-calendar"></i> Born: {{ $author->birth_date->format('M d, Y') }}
                                </p>
                            @endif
                            @if($author->bio)
                                <p class="text-muted small mt-2">{{ Str::limit($author->bio, 80) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-people fs-1"></i>
                    <p class="mt-2">No authors available yet.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $authors->links() }}</div>
    </div>
@endsection
