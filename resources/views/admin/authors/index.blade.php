<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Authors</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4" style="display:flex;justify-content:flex-end;">
                <a href="{{ route('admin.authors.create') }}" style="display:inline-block;padding:8px 14px;border-radius:6px;background:#4f46e5;color:#fff;text-decoration:none;font-size:14px;font-weight:600;">
                    + Add Author
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">S.No.</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Birth Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Books</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($authors as $author)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $author->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        @if($author->profile_photo_url)
                                            <img src="{{ $author->profile_photo_url }}" alt="{{ $author->name }}" class="h-9 w-9 rounded-full object-cover border border-gray-200">
                                        @else
                                            <div class="h-9 w-9 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center text-xs font-semibold">
                                                {{ strtoupper(substr($author->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <a href="{{ route('admin.authors.show', $author) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">{{ $author->name }}</a>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $author->birth_date?->format('M d, Y') ?? '—' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">{{ $author->books_count }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;">
                                    <a href="{{ route('admin.authors.show', $author) }}" style="display:inline-block;padding:6px 10px;border-radius:6px;background:#334155;color:#fff;text-decoration:none;font-size:13px;line-height:1;">View</a>
                                    <a href="{{ route('admin.authors.edit', $author) }}" style="display:inline-block;padding:6px 10px;border-radius:6px;background:#d97706;color:#fff;text-decoration:none;font-size:13px;line-height:1;">Edit</a>
                                    <form action="{{ route('admin.authors.destroy', $author) }}" method="POST" class="inline" onsubmit="return confirm('Delete this author and all their books?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="display:inline-block;padding:6px 10px;border-radius:6px;background:#dc2626;color:#fff;border:none;font-size:13px;line-height:1;cursor:pointer;">Delete</button>
                                    </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">No authors found. Add one to get started!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($authors->hasPages())
                <div class="mt-4" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                    <div style="font-size:14px;color:#4b5563;">
                        Showing {{ $authors->firstItem() }} to {{ $authors->lastItem() }} of {{ $authors->total() }} authors
                    </div>
                    <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                        @if($authors->onFirstPage())
                            <span style="padding:6px 10px;border:1px solid #d1d5db;border-radius:6px;color:#9ca3af;">Previous</span>
                        @else
                            <a href="{{ $authors->previousPageUrl() }}" style="padding:6px 10px;border:1px solid #d1d5db;border-radius:6px;color:#111827;text-decoration:none;">Previous</a>
                        @endif

                        @for($page = 1; $page <= $authors->lastPage(); $page++)
                            @if($page === $authors->currentPage())
                                <span style="padding:6px 10px;border:1px solid #4f46e5;border-radius:6px;background:#4f46e5;color:#ffffff;">{{ $page }}</span>
                            @else
                                <a href="{{ $authors->url($page) }}" style="padding:6px 10px;border:1px solid #d1d5db;border-radius:6px;color:#111827;text-decoration:none;">{{ $page }}</a>
                            @endif
                        @endfor

                        @if($authors->hasMorePages())
                            <a href="{{ $authors->nextPageUrl() }}" style="padding:6px 10px;border:1px solid #d1d5db;border-radius:6px;color:#111827;text-decoration:none;">Next</a>
                        @else
                            <span style="padding:6px 10px;border:1px solid #d1d5db;border-radius:6px;color:#9ca3af;">Next</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
