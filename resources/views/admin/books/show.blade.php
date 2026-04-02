<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $book->title }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.books.edit', $book) }}" class="bg-yellow-500 text-white px-3 py-1.5 rounded-md text-sm hover:bg-yellow-600">Edit</a>
                <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Delete this book?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded-md text-sm hover:bg-red-700">Delete</button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($book->cover_image_url)
                    <div class="mb-6">
                        <img
                            src="{{ $book->cover_image_url }}"
                            alt="{{ $book->title }}"
                            class="h-56 w-40 rounded object-cover border border-gray-200"
                            style="width:140px;height:190px;object-fit:cover;border:1px solid #e5e7eb;border-radius:8px;display:block;"
                        >
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Author</p>
                        <a href="{{ route('admin.authors.show', $book->author) }}" class="text-indigo-600 hover:text-indigo-900">{{ $book->author->name }}</a>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">ISBN</p>
                        <p class="font-mono">{{ $book->isbn }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Publish Date</p>
                        <p>{{ $book->publish_date?->format('M d, Y') ?? '—' }}</p>
                    </div>
                </div>

                @if($book->description)
                    <div class="border-t pt-4">
                        <p class="text-sm font-medium text-gray-500 mb-1">Description</p>
                        <p class="text-gray-700">{{ $book->description }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
