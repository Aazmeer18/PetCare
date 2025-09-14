<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CareOption;

class CareOptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $careOptions = [
            // Feeding Articles
            [
                'category' => 'Feeding',
                'type' => 'Article',
                'title' => 'How to Feed Your Dog',
                'content' => 'Feed your dog twice a day with balanced nutrition. Avoid giving human food.',
                'video_link' => null
            ],
            [
                'category' => 'Feeding',
                'type' => 'Video',
                'title' => 'Dog Feeding Tips',
                'content' => null,
                'video_link' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'
            ],
            [
                'category' => 'Feeding',
                'type' => 'FAQ',
                'title' => 'Can I give my dog milk?',
                'content' => 'Some dogs are lactose intolerant. Give milk in small quantities and monitor for any issues.',
                'video_link' => null
            ],

            // Hygiene Articles
            [
                'category' => 'Hygiene',
                'type' => 'Article',
                'title' => 'Bathing Your Pet',
                'content' => 'Bath your pet once every 2-3 weeks. Use pet-friendly shampoo.',
                'video_link' => null
            ],
            [
                'category' => 'Hygiene',
                'type' => 'Video',
                'title' => 'Pet Grooming Basics',
                'content' => null,
                'video_link' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'
            ],
            [
                'category' => 'Hygiene',
                'type' => 'FAQ',
                'title' => 'How often should I trim my cat’s nails?',
                'content' => 'Trim your cat’s nails every 2-3 weeks to avoid overgrowth.',
                'video_link' => null
            ],

            // Exercise Articles
            [
                'category' => 'Exercise',
                'type' => 'Article',
                'title' => 'Daily Dog Exercise',
                'content' => 'Take your dog for a 30-minute walk every day. Include some playtime.',
                'video_link' => null
            ],
            [
                'category' => 'Exercise',
                'type' => 'Video',
                'title' => 'Fun Pet Exercises',
                'content' => null,
                'video_link' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'
            ],
            [
                'category' => 'Exercise',
                'type' => 'FAQ',
                'title' => 'Can cats exercise indoors?',
                'content' => 'Yes! Provide toys and climbing structures to keep your cat active.',
                'video_link' => null
            ],
        ];

        foreach ($careOptions as $option) {
            CareOption::create($option);
        }
    }
}
