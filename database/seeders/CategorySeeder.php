<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Seminar' => [
                'Teknologi Digital',
                'Karier',
                'Kewirausahaan',
                'Pendidikan',
                'Bisnis',
            ],

            'Workshop' => [
                'UI/UX Design',
                'Web Development',
                'Mobile Development',
                'Digital Marketing',
                'Data Science',
            ],

            'Kompetisi' => [
                'Pemrograman',
                'UI/UX',
                'Business Plan',
                'Desain Grafis',
                'Karya Ilmiah',
            ],

            'Hiburan' => [
                'Musik',
                'Seni',
                'Budaya',
                'Festival',
                'Pertunjukan',
            ],

            'Webinar' => [
                'Artificial Intelligence',
                'Cyber Security',
                'Karier',
                'Teknologi',
                'Bisnis Digital',
            ],

            'Gathering' => [
                'Alumni',
                'Komunitas',
                'Networking',
                'Reuni',
                'Kebersamaan',
            ],
        ];

        foreach ($categories as $parentName => $subcategories) {

            $parent = Category::firstOrCreate(
                [
                    'name' => $parentName,
                    'parent_id' => null,
                ],
                [
                    'description' => 'Kategori event ' . $parentName,
                ]
            );

            foreach ($subcategories as $subcategoryName) {
                Category::firstOrCreate(
                    [
                        'name' => $subcategoryName,
                        'parent_id' => $parent->id,
                    ],
                    [
                        'description' => 'Subkategori ' . $subcategoryName,
                    ]
                );
            }
        }
    }
}
