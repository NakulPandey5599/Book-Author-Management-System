<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $author->name }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.authors.edit', $author) }}" class="bg-yellow-500 text-white px-3 py-1.5 rounded-md text-sm hover:bg-yellow-600">Edit</a>
                <form action="{{ route('admin.authors.destroy', $author) }}" method="POST" onsubmit="return confirm('Delete this author and all their books?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded-md text-sm hover:bg-red-700">Delete</button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-center">
                        @if($author->profile_photo_url)
                            <img src="{{ $author->profile_photo_url }}" alt="{{ $author->name }}" class="w-20 h-20 rounded-full object-cover mx-auto mb-4 border border-gray-200">
                        @else
                            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-content-center mx-auto mb-4">
                                <svg class="w-10 h-10 text-gray-400 mx-auto mt-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        @endif
                        <h3 class="text-lg font-semibold text-gray-900">{{ $author->name }}</h3>
                        @if($author->birth_date)
                            <p class="text-sm text-gray-500 mt-1">Born: {{ $author->birth_date->format('M d, Y') }}</p>
                        @endif
                        @if($author->bio)
                            <p class="text-sm text-gray-600 mt-3">{{ $author->bio }}</p>
                        @endif
                    </div>
                </div>

                <div class="md:col-span-2">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Books ({{ $author->books->count() }})</h3>
                        <a href="{{ route('admin.books.create', ['author_id' => $author->id]) }}" class="bg-indigo-600 text-white px-3 py-1.5 rounded-md text-sm hover:bg-indigo-700">+ Add Book</a>
                    </div>

                    @forelse($author->books as $book)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 mb-3 flex justify-between items-center">
                            <div>
                                <a href="{{ route('admin.books.show', $book) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">{{ $book->title }}</a>
                                <p class="text-sm text-gray-500">
                                    ISBN: {{ $book->isbn }}
                                    @if($book->publish_date) &middot; {{ $book->publish_date->format('M d, Y') }} @endif
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.books.edit', $book) }}" class="text-yellow-600 hover:text-yellow-900 text-sm">Edit</a>
                                <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Delete this book?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 text-center text-gray-500">
                            No books yet. Add one above!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
