<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\BlogMedia;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                [
                    'media_url' => 'assets/videos/3.webm',
                    'media_type' => 1,
                ],

            ],
            [
                [
                    'media_url' => 'assets/videos/tomato.webm',
                    'media_type' => 1, //video
                ],
                [
                    'media_url' => 'assets/images/plants/tomatos/mediums/1.webp',
                    'media_type' => 0, //image
                ],
                [
                    'media_url' => 'assets/images/plants/tomatos/mediums/3.webp',
                    'media_type' => 0, //image
                ],
                [
                    'media_url' => 'assets/images/plants/tomatos/mediums/4.webp',
                    'media_type' => 0, //image
                ],

            ],
            [
                [
                    'media_url' => 'assets/videos/2.webm',
                    'media_type' => 1,
                ],

            ],
            [
                [
                    'media_url' => 'assets/images/plants/roses/reds/1.jpeg',
                    'media_type' => 0, //image
                ],
            ],
            [
                [
                    'media_url' => 'assets/images/plants/roses/rose1.webp',
                    'media_type' => 0, //image
                ],
                [
                    'media_url' => 'assets/images/plants/roses/rose2.jpeg',
                    'media_type' => 0, //image
                ],
                [
                    'media_url' => 'assets/images/plants/roses/rose3.webp',
                    'media_type' => 0, //image
                ],
                [
                    'media_url' => 'assets/images/plants/roses/rose4.jpge',
                    'media_type' => 0, //image
                ],

            ],
            [
                [
                    'media_url' => 'assets/images/plants/jasmines/1.jpeg',
                    'media_type' => 0, //image
                ],
                [
                    'media_url' => 'assets/images/plants/jasmines/2.jpeg',
                    'media_type' => 0, //image
                ],
                [
                    'media_url' => 'assets/images/plants/jasmines/3.jpeg',
                    'media_type' => 0, //image
                ],
            ],
            [
                [
                    'media_url' => 'https://www.youtube.com/embed/X_hnfG2T5UY?si=TarQTIj1hYIRz1v3&amp;start=2',
                    'media_type' => 2, //iframe-youtude
                ],
                [
                    'media_url' => 'assets/images/plants/roses/reds/1.jpeg',
                    'media_type' => 0, //image
                ],
                [
                    'media_url' => 'assets/images/plants/roses/reds/3.jpeg',
                    'media_type' => 0, //image
                ],

            ],
            [
                [
                    'media_url' => 'assets/videos/1.webm',
                    'media_type' => 1,
                ],

            ],
            [
                [
                    'media_url' => 'assets/images/plants/jasmines/4.jpeg',
                    'media_type' => 0, //image
                ],
                [
                    'media_url' => 'assets/images/plants/jasmines/5.jpeg',
                    'media_type' => 0, //image
                ],
                [
                    'media_url' => 'assets/images/plants/jasmines/3.jpeg',
                    'media_type' => 0, //image
                ],
            ],

            [
                [
                    'media_url' => 'assets/videos/4.mp4',
                    'media_type' => 1,
                ],

            ],
            [
                [
                    'media_url' => "https://www.youtube.com/embed/rsD2VJ65hEA?si=zkRvy8SOWDa_L5ub",
                    'media_type' => 2, //iframe-youtude
                ],

            ],
            [
                [
                    'media_url' => "https://www.youtube.com/embed/CLrsp4c_6VE?si=Era_YMzVKFVwZXjF",
                    'media_type' => 2, //iframe-youtude
                ],

            ],
            [
                [
                    'media_url' => "https://www.youtube.com/embed/X_hnfG2T5UY?si=TarQTIj1hYIRz1v3&amp;start=2",
                    'media_type' => 2, //iframe-youtude
                ],

            ],
        ];

        $blogs = Blog::factory()->count(13)->create();

        $blogs->each(function ($blog) use ($data) {
            // $blog->images()->saveMany(
            //     BlogImage::factory()->count(rand(1, 5))->create([
            //         'blog_id' => $blog->id,
            //     ])
            // );
            $medias = $data[rand(0, count($data)-1)];
            foreach ($medias as $media) {
                BlogMedia::create(
                    [
                        'blog_id' => $blog->id,
                        'media_url' => $media['media_url'],
                        'media_type' => $media['media_type']
                    ]
                );
            }
        });
    }
}
