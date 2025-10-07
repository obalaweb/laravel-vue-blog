<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrator',
                'slug' => 'admin',
                'description' => 'Full system access with all permissions',
                'permissions' => [
                    'posts.create',
                    'posts.read',
                    'posts.update',
                    'posts.delete',
                    'comments.create',
                    'comments.read',
                    'comments.update',
                    'comments.delete',
                    'tags.create',
                    'tags.read',
                    'tags.update',
                    'tags.delete',
                    'users.create',
                    'users.read',
                    'users.update',
                    'users.delete',
                    'roles.create',
                    'roles.read',
                    'roles.update',
                    'roles.delete',
                    'settings.read',
                    'settings.update',
                ],
            ],
            [
                'name' => 'Writer',
                'slug' => 'writer',
                'description' => 'Can create and manage their own posts',
                'permissions' => [
                    'posts.create',
                    'posts.read',
                    'posts.update',
                    'posts.delete.own',
                    'comments.read',
                    'comments.update.own',
                    'tags.read',
                ],
            ],
            [
                'name' => 'Editor',
                'slug' => 'editor',
                'description' => 'Can manage all posts and comments',
                'permissions' => [
                    'posts.create',
                    'posts.read',
                    'posts.update',
                    'posts.delete',
                    'comments.create',
                    'comments.read',
                    'comments.update',
                    'comments.delete',
                    'tags.create',
                    'tags.read',
                    'tags.update',
                ],
            ],
            [
                'name' => 'SEO Expert',
                'slug' => 'seo-expert',
                'description' => 'Can manage SEO settings and meta data',
                'permissions' => [
                    'posts.read',
                    'posts.update.seo',
                    'comments.read',
                    'tags.read',
                    'settings.read',
                    'settings.update.seo',
                ],
            ],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::create($role);
        }
    }
}
