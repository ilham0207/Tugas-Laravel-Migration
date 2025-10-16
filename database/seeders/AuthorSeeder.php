<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            ['name' => 'J.K. Rowling', 'bio' => 'Penulis seri Harry Potter.'],
            ['name' => 'George R.R. Martin', 'bio' => 'Penulis A Song of Ice and Fire.'],
            ['name' => 'J.R.R. Tolkien', 'bio' => 'Penulis The Lord of the Rings.'],
            ['name' => 'Haruki Murakami', 'bio' => 'Penulis asal Jepang.'],
            ['name' => 'Agatha Christie', 'bio' => 'Penulis misteri terkenal.'],
        ];

        foreach ($authors as $author) {
            Author::create($author);
        }
    }
}
