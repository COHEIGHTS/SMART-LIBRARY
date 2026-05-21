<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [

            [
                'book_id' => 'BK001',
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'category' => 'Programming',
                'quantity' => 15,
                'available' => 15,
                'description' => 'A handbook of agile software craftsmanship.',
            ],

            [
                'book_id' => 'BK002',
                'title' => 'The Pragmatic Programmer',
                'author' => 'Andrew Hunt',
                'category' => 'Programming',
                'quantity' => 10,
                'available' => 10,
                'description' => 'Classic guide for modern developers.',
            ],

            [
                'book_id' => 'BK003',
                'title' => 'Introduction to Algorithms',
                'author' => 'Thomas H. Cormen',
                'category' => 'Computer Science',
                'quantity' => 12,
                'available' => 12,
                'description' => 'Comprehensive algorithms textbook.',
            ],

            [
                'book_id' => 'BK004',
                'title' => 'Artificial Intelligence: A Modern Approach',
                'author' => 'Stuart Russell',
                'category' => 'AI',
                'quantity' => 8,
                'available' => 8,
                'description' => 'Foundational AI concepts and applications.',
            ],

            [
                'book_id' => 'BK005',
                'title' => 'Deep Learning',
                'author' => 'Ian Goodfellow',
                'category' => 'AI',
                'quantity' => 7,
                'available' => 7,
                'description' => 'Deep learning theory and practice.',
            ],

            [
                'book_id' => 'BK006',
                'title' => 'Laravel Up and Running',
                'author' => 'Matt Stauffer',
                'category' => 'Web Development',
                'quantity' => 14,
                'available' => 14,
                'description' => 'Laravel framework practical guide.',
            ],

            [
                'book_id' => 'BK007',
                'title' => 'Eloquent JavaScript',
                'author' => 'Marijn Haverbeke',
                'category' => 'Programming',
                'quantity' => 11,
                'available' => 11,
                'description' => 'Modern JavaScript programming.',
            ],

            [
                'book_id' => 'BK008',
                'title' => 'Python Crash Course',
                'author' => 'Eric Matthes',
                'category' => 'Programming',
                'quantity' => 13,
                'available' => 13,
                'description' => 'Hands-on Python introduction.',
            ],

            [
                'book_id' => 'BK009',
                'title' => 'Database System Concepts',
                'author' => 'Abraham Silberschatz',
                'category' => 'Database',
                'quantity' => 9,
                'available' => 9,
                'description' => 'Comprehensive database systems concepts.',
            ],

            [
                'book_id' => 'BK010',
                'title' => 'Computer Networks',
                'author' => 'Andrew S. Tanenbaum',
                'category' => 'Networking',
                'quantity' => 10,
                'available' => 10,
                'description' => 'Networking principles and architecture.',
            ],

            [
                'book_id' => 'BK011',
                'title' => 'Operating System Concepts',
                'author' => 'Abraham Silberschatz',
                'category' => 'Operating Systems',
                'quantity' => 6,
                'available' => 6,
                'description' => 'Operating systems design and concepts.',
            ],

            [
                'book_id' => 'BK012',
                'title' => 'The Clean Coder',
                'author' => 'Robert C. Martin',
                'category' => 'Software Engineering',
                'quantity' => 10,
                'available' => 10,
                'description' => 'Professionalism in software development.',
            ],

            [
                'book_id' => 'BK013',
                'title' => 'You Don’t Know JS',
                'author' => 'Kyle Simpson',
                'category' => 'Programming',
                'quantity' => 16,
                'available' => 16,
                'description' => 'Deep dive into JavaScript.',
            ],

            [
                'book_id' => 'BK014',
                'title' => 'Machine Learning',
                'author' => 'Tom M. Mitchell',
                'category' => 'AI',
                'quantity' => 5,
                'available' => 5,
                'description' => 'Machine learning fundamentals.',
            ],

            [
                'book_id' => 'BK015',
                'title' => 'HTML and CSS',
                'author' => 'Jon Duckett',
                'category' => 'Web Design',
                'quantity' => 18,
                'available' => 18,
                'description' => 'Beginner friendly web design book.',
            ],

        ];

        foreach ($books as $book) {

            Book::create($book);

        }
    }
}