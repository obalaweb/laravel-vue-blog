<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create tags
        $tags = [
            ['name' => 'Laravel', 'slug' => 'laravel', 'color' => '#FF2D20'],
            ['name' => 'Vue.js', 'slug' => 'vuejs', 'color' => '#4FC08D'],
            ['name' => 'JavaScript', 'slug' => 'javascript', 'color' => '#F7DF1E'],
            ['name' => 'PHP', 'slug' => 'php', 'color' => '#777BB4'],
            ['name' => 'Web Development', 'slug' => 'web-development', 'color' => '#61DAFB'],
            ['name' => 'Tutorial', 'slug' => 'tutorial', 'color' => '#FF6B6B'],
            ['name' => 'Tips', 'slug' => 'tips', 'color' => '#4ECDC4'],
        ];

        foreach ($tags as $tagData) {
            \App\Models\Tag::create($tagData);
        }

        // Create a sample user
        $user = \App\Models\User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => \Hash::make('password'),
            'role_id' => \App\Models\Role::where('slug', 'admin')->first()->id,
        ]);

        // Create sample posts
        $posts = [
            [
                'title' => 'Getting Started with Laravel and Inertia.js',
                'slug' => 'getting-started-with-laravel-and-inertia-js',
                'excerpt' => 'Learn how to build modern web applications using Laravel and Inertia.js for a seamless development experience.',
                'content' => '<p>Laravel and Inertia.js make a powerful combination for building modern web applications. In this tutorial, we\'ll explore how to set up a new project and create your first pages.</p><p>Inertia.js allows you to build single-page applications using classic server-side routing and controllers, without the complexity of building an API.</p><h2>Setting Up the Project</h2><p>First, create a new Laravel project and install Inertia.js:</p><pre><code>composer create-project laravel/laravel my-app
cd my-app
composer require inertiajs/inertia-laravel
npm install @inertiajs/vue3 vue</code></pre><p>This will give you a solid foundation to build upon.</p>',
                'status' => 'published',
                'published_at' => now(),
                'meta_data' => [
                    'meta_title' => 'Getting Started with Laravel and Inertia.js - Complete Guide',
                    'meta_description' => 'Learn how to build modern web applications using Laravel and Inertia.js. Step-by-step tutorial with examples.',
                    'meta_keywords' => 'laravel, inertia.js, vue.js, web development, tutorial'
                ]
            ],
            [
                'title' => 'Building a Blog with Vue.js and Laravel',
                'slug' => 'building-a-blog-with-vue-js-and-laravel',
                'excerpt' => 'Create a full-featured blog application using Vue.js for the frontend and Laravel for the backend.',
                'content' => '<p>In this comprehensive guide, we\'ll build a complete blog application from scratch using Vue.js and Laravel.</p><p>We\'ll cover user authentication, post management, commenting system, and more.</p><h2>Project Structure</h2><p>Our blog will have the following features:</p><ul><li>User registration and authentication</li><li>Post creation and management</li><li>Comment system</li><li>Tag system</li><li>Admin panel</li></ul><p>Let\'s start building!</p>',
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'meta_data' => [
                    'meta_title' => 'Building a Blog with Vue.js and Laravel - Complete Tutorial',
                    'meta_description' => 'Learn how to build a full-featured blog application using Vue.js and Laravel. Includes authentication, post management, and more.',
                    'meta_keywords' => 'vue.js, laravel, blog, tutorial, web development'
                ]
            ],
            [
                'title' => 'Advanced Vue.js Techniques',
                'slug' => 'advanced-vue-js-techniques',
                'excerpt' => 'Explore advanced Vue.js concepts including composition API, custom hooks, and performance optimization.',
                'content' => '<p>Vue.js 3 introduced the Composition API, which provides a more flexible way to organize component logic.</p><p>In this article, we\'ll explore advanced techniques that will make your Vue.js applications more maintainable and performant.</p><h2>Composition API</h2><p>The Composition API allows you to organize your component logic by feature rather than by option type.</p><p>This makes your code more readable and reusable across components.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'meta_data' => [
                    'meta_title' => 'Advanced Vue.js Techniques - Composition API Guide',
                    'meta_description' => 'Learn advanced Vue.js techniques including composition API, custom hooks, and performance optimization.',
                    'meta_keywords' => 'vue.js, composition api, advanced techniques, performance'
                ]
            ],
            [
                'title' => 'Laravel Best Practices for 2025',
                'slug' => 'laravel-best-practices-for-2025',
                'excerpt' => 'Discover the latest Laravel best practices and patterns for building scalable applications.',
                'content' => '<p>Laravel continues to evolve, and with each new version, we get better tools and patterns for building applications.</p><p>In this article, we\'ll cover the best practices that every Laravel developer should know in 2025.</p><h2>Database Design</h2><p>Proper database design is crucial for application performance and maintainability.</p><p>Use migrations, seeders, and factories to manage your database schema effectively.</p>',
                'status' => 'draft',
                'published_at' => null,
                'meta_data' => [
                    'meta_title' => 'Laravel Best Practices for 2025 - Complete Guide',
                    'meta_description' => 'Learn the latest Laravel best practices and patterns for building scalable applications in 2025.',
                    'meta_keywords' => 'laravel, best practices, 2025, patterns, scalability'
                ]
            ]
        ];

        foreach ($posts as $postData) {
            $post = \App\Models\Post::create(array_merge($postData, [
                'user_id' => $user->id,
                'views_count' => rand(10, 1000),
                'likes_count' => rand(5, 100),
            ]));

            // Attach random tags to posts
            $randomTags = \App\Models\Tag::inRandomOrder()->limit(rand(2, 4))->get();
            $post->tags()->attach($randomTags->pluck('id'));
        }
    }
}
