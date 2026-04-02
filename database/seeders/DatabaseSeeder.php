<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('12345678'),
            ]
        );

        $authors = Author::factory(5)->create();

        $authors->each(function (Author $author) {
            $author->update([
                'profile_photo_path' => $this->storePlaceholderImage(
                    'authors',
                    $author->name,
                    'Author'
                ),
            ]);

            Book::factory(rand(1, 4))
                ->create(['author_id' => $author->id])
                ->each(function (Book $book) {
                    $book->update([
                        'cover_image_path' => $this->storePlaceholderImage(
                            'books',
                            $book->title,
                            'Book'
                        ),
                    ]);
                });
        });
    }

    private function storePlaceholderImage(string $directory, string $label, string $type): string
    {
        $safeName = Str::slug(Str::limit($label, 30, ''));
        $fileName = sprintf('%s-%s.svg', $safeName ?: strtolower($type), Str::random(6));

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="600" height="800" viewBox="0 0 600 800">
  <rect width="100%" height="100%" fill="#e5e7eb"/>
  <rect x="40" y="40" width="520" height="720" rx="20" fill="#d1d5db"/>
  <text x="50%" y="46%" dominant-baseline="middle" text-anchor="middle" font-size="46" fill="#374151" font-family="Arial, sans-serif">{$type}</text>
  <text x="50%" y="56%" dominant-baseline="middle" text-anchor="middle" font-size="24" fill="#4b5563" font-family="Arial, sans-serif">{$this->escapeForSvg(Str::limit($label, 28))}</text>
</svg>
SVG;

        $path = "{$directory}/{$fileName}";
        Storage::disk('public')->put($path, $svg);

        return $path;
    }

    private function escapeForSvg(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
