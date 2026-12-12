<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'Learn Programming', 
                'category_id' => 1, 
                'author' => 'Ahmed Mohammed', 
                'quantity' => 5, 
                'price' => 50, 
                'description' => 'A great book to learn programming.', 
                'cover_image' => 'book1.jpeg' 
            ],
            [
                'title' => 'Mathematics Basics', 
                'category_id' => 2, 
                'author' => 'Dr. Ali Hassan', 
                'quantity' => 3, 
                'price' => 40, 
                'description' => 'A comprehensive book on mathematics.', 
                'cover_image' => 'book2.jpeg'
            ],
            [
                'title' => 'Introduction to Networking', 
                'category_id' => 3, 
                'author' => 'Eng. Samer', 
                'quantity' => 2, 
                'price' => 30, 
                'description' => 'Learn the basics of computer networks.', 
                'cover_image' => 'book3.jpeg'
            ],
            [
                'title' => 'Information Security', 
                'category_id' => 4, 
                'author' => 'Eng. Layla', 
                'quantity' => 4, 
                'price' => 60, 
                'description' => 'A book on cybersecurity and information protection.', 
                'cover_image' => 'book4.jpeg'
            ],
            [
                'title' => 'Database Systems', 
                'category_id' => 5, 
                'author' => 'Dr. Khaled', 
                'quantity' => 6, 
                'price' => 45, 
                'description' => 'Understanding database design and management.', 
                'cover_image' => 'book5.jpeg'
            ],
            [
                'title' => 'Modern Physics', 
                'category_id' => 6, 
                'author' => 'Dr. Rami', 
                'quantity' => 3, 
                'price' => 35, 
                'description' => 'Exploring the concepts of modern physics.', 
                'cover_image' => 'book6.jpeg'
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}