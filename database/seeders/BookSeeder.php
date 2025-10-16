<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'Harry Potter', 'year' => 1997, 'author_id' => 1, 'genre_id' => 1],
            ['title' => 'Game of Thrones', 'year' => 1996, 'author_id' => 2, 'genre_id' => 1],
            ['title' => 'The Hobbit', 'year' => 1937, 'author_id' => 3, 'genre_id' => 2],
            ['title' => 'Kafka on the Shore', 'year' => 2002, 'author_id' => 4, 'genre_id' => 5],
            ['title' => 'Murder on the Orient Express', 'year' => 1934, 'author_id' => 5, 'genre_id' => 3],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
