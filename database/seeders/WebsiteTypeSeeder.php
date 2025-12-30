<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WebsiteTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('website_types')->insert([
            [
                'name' => 'Personal Website',
                'identifier' => 'personal-website',
                'icon' => 'user', // Heroicons: user
                'description' => 'Created by individuals to share personal stories, portfolios, or hobbies.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Journal Website',
                'identifier' => 'journal-website',
                'icon' => 'book-open', // Heroicons: book-open
                'description' => 'Digital journals for personal reflection or structured content like research journals.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Blog Website',
                'identifier' => 'blog-website',
                'icon' => 'pencil', // Heroicons: pencil
                'description' => 'Regularly updated content on a specific topic.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'News Website',
                'identifier' => 'news-website',
                'icon' => 'newspaper', // Heroicons: newspaper
                'description' => 'Focuses on current events, articles, and reports.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Corporate Website',
                'identifier' => 'corporate-website',
                'icon' => 'building-office', // Heroicons: building-office
                'description' => 'Represents businesses, brands, or organizations.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Educational Website',
                'identifier' => 'educational-website',
                'icon' => 'academic-cap', // Heroicons: academic-cap
                'description' => 'Provides learning materials, courses, or academic resources.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'E-Commerce Website',
                'identifier' => 'ecommerce-website',
                'icon' => 'shopping-cart', // Heroicons: shopping-cart
                'description' => 'Sell products or services online.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Forum & Community Website',
                'identifier' => 'forum-website',
                'icon' => 'chat-bubble-left', // Heroicons: chat-bubble-left
                'description' => 'Encourages discussions and knowledge sharing.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Social Networking Website',
                'identifier' => 'social-networking-website',
                'icon' => 'users', // Heroicons: users
                'description' => 'Allows users to connect, share content, and interact.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Entertainment Website',
                'identifier' => 'entertainment-website',
                'icon' => 'play', // Heroicons: play
                'description' => 'Focuses on media content like videos, games, or memes.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Portfolio Website',
                'identifier' => 'portfolio-website',
                'icon' => 'briefcase', // Heroicons: briefcase
                'description' => 'Showcases creative or professional work.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Nonprofit & Advocacy Website',
                'identifier' => 'nonprofit-website',
                'icon' => 'heart', // Heroicons: heart
                'description' => 'Raises awareness and supports causes.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Government Website',
                'identifier' => 'government-website',
                'icon' => 'globe-alt', // Heroicons: globe-alt
                'description' => 'Provides official information and services.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Wiki & Informational Website',
                'identifier' => 'wiki-website',
                'icon' => 'information-circle', // Heroicons: information-circle
                'description' => 'Contains user-generated or curated knowledge.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ]);
    }
}
