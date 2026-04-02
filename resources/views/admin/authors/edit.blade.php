<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Author</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.authors.update', $author) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $author->name) }}" required
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-1">Birth Date</label>
                        <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', $author->birth_date?->format('Y-m-d')) }}"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('birth_date') border-red-500 @enderror">
                        @error('birth_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label for="bio" class="block text-sm font-medium text-gray-700 mb-1">Biography</label>
                        <textarea id="bio" name="bio" rows="4"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('bio') border-red-500 @enderror">{{ old('bio', $author->bio) }}</textarea>
                        @error('bio') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label for="profile_photo" class="block text-sm font-medium text-gray-700 mb-1">Profile Photo</label>
                        @if($author->profile_photo_url)
                            <div class="mb-2">
                                <img src="{{ $author->profile_photo_url }}" alt="{{ $author->name }}" class="h-20 w-20 rounded-full object-cover border border-gray-200">
                            </div>
                        @endif
                        <input type="file" id="profile_photo" name="profile_photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('profile_photo') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-gray-500">Upload a new image to replace existing photo. Max size: 2MB.</p>
                        @error('profile_photo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button
                            type="submit"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700"
                            style="display:inline-block;padding:10px 16px;border-radius:6px;background:#4f46e5;color:#fff;border:none;font-size:15px;font-weight:600;line-height:1;white-space:nowrap;cursor:pointer;"
                        >
                            Update Author
                        </button>
                        <a href="{{ route('admin.authors.show', $author) }}" class="text-sm text-gray-600 hover:text-gray-900" style="display:inline-block;padding:10px 4px;font-size:15px;line-height:1;white-space:nowrap;">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
