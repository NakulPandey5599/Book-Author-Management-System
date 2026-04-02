<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAuthorRequest;
use App\Http\Requests\UpdateAuthorRequest;
use App\Models\Author;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function index(): View
    {
        $authors = Author::withCount('books')->latest()->paginate(4);

        return view('admin.authors.index', compact('authors'));
    }

    public function create(): View
    {
        return view('admin.authors.create');
    }

    public function store(StoreAuthorRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo_path'] = $request->file('profile_photo')->store('authors', 'public');
        }

        Author::create($data);

        return redirect()->route('admin.authors.index')->with('success', 'Author created successfully.');
    }

    public function show(Author $author): View
    {
        $author->load('books');

        return view('admin.authors.show', compact('author'));
    }

    public function edit(Author $author): View
    {
        return view('admin.authors.edit', compact('author'));
    }

    public function update(UpdateAuthorRequest $request, Author $author): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('profile_photo')) {
            if ($author->profile_photo_path && Storage::disk('public')->exists($author->profile_photo_path)) {
                Storage::disk('public')->delete($author->profile_photo_path);
            }

            $data['profile_photo_path'] = $request->file('profile_photo')->store('authors', 'public');
        }

        $author->update($data);

        return redirect()->route('admin.authors.show', $author)->with('success', 'Author updated successfully.');
    }

    public function destroy(Author $author): RedirectResponse
    {
        if ($author->profile_photo_path && Storage::disk('public')->exists($author->profile_photo_path)) {
            Storage::disk('public')->delete($author->profile_photo_path);
        }

        $author->delete();

        return redirect()->route('admin.authors.index')->with('success', 'Author deleted successfully.');
    }
}
