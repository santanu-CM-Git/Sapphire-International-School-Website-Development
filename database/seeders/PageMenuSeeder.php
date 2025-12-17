<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PageMenu;

class PageMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'title' => 'Home',
                'page_slug' => 'home',
                'order' => 1,
                'status' => 'Active'
            ],
            [
                'title' => 'About Us',
                'page_slug' => 'about-us',
                'order' => 2,
                'status' => 'Active'
            ],
            [
                'title' => 'Our Legacy',
                'page_slug' => 'our-legacy',
                'order' => 3,
                'status' => 'Active'
            ],
            [
                'title' => 'Our Core Values',
                'page_slug' => 'our-core-values',
                'order' => 4,
                'status' => 'Active'
            ],
            [
                'title' => 'Why Sapphire',
                'page_slug' => 'why-sapphire',
                'order' => 5,
                'status' => 'Active'
            ],
            [
                'title' => 'Message from Leaders',
                'page_slug' => 'message-from-leaders',
                'order' => 6,
                'status' => 'Active'
            ],
            [
                'title' => 'Awards & Accolades',
                'page_slug' => 'awards-accolades',
                'order' => 7,
                'status' => 'Active'
            ],
            [
                'title' => 'Learning Stages',
                'page_slug' => 'learning-stages',
                'order' => 8,
                'status' => 'Active'
            ],
            [
                'title' => 'Curriculum & Pedagogy',
                'page_slug' => 'curriculum-pedagogy',
                'order' => 9,
                'status' => 'Active'
            ],
            [
                'title' => 'Programs for Learner',
                'page_slug' => 'programs-for-learner',
                'order' => 10,
                'status' => 'Active'
            ],
            [
                'title' => 'Safety & Security',
                'page_slug' => 'safety-and-security',
                'order' => 11,
                'status' => 'Active'
            ],
            [
                'title' => 'School Infrastructure',
                'page_slug' => 'school-infrastructure',
                'order' => 12,
                'status' => 'Active'
            ],
            [
                'title' => 'Program for Panchkosh',
                'page_slug' => 'program-for-panchkosh',
                'order' => 13,
                'status' => 'Active'
            ]
        ];

        foreach ($menus as $menu) {
            PageMenu::create($menu);
        }
    }
}
