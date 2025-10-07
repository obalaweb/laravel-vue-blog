# Simple Blog (Laravel 12 + Inertia.js + Vue 3)

An expert-level yet compact blog platform with an admin panel, RBAC, tags, comments, and responsive UI.

## Stack
- Laravel 12 (PHP 8.2)
- Inertia.js + Vue 3.4, Vite, Tailwind CSS
- Eloquent ORM, Migrations, Seeders
- Ziggy (route helpers)

## Features
- Public blog: list, view posts, related posts, tags, social sharing
- Comments: guest and authenticated; moderation; pending/approved/spam/trash
- RBAC roles: Admin, Editor, Writer, SEO Expert
- Admin panel: dashboard, posts CRUD, comments moderation, tags CRUD, users CRUD
- SEO fields on posts (meta title/description/keywords)
- Slug-based routing for posts and tags
- Responsive layouts for desktop, tablet, mobile

## Requirements
- PHP 8.2+
- Composer
- Node 18+
- SQLite (default) or MySQL/PostgreSQL

## Setup

### 1) Install deps
```bash
composer install
npm install
```

### 2) Environment
```bash
cp .env.example .env
php artisan key:generate
```

SQLite (default):
```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```
Create file:
```bash
mkdir -p database && touch database/database.sqlite
```

### 3) Migrate + seed
```bash
php artisan migrate
php artisan db:seed --class=Database\\Seeders\\RoleSeeder
php artisan db:seed --class=Database\\Seeders\\PostSeeder
```

### 4) Run
- Backend:
```bash
php artisan serve
```
- Frontend:
```bash
npm run dev
```
Visit `http://localhost:8000`.

## Default Access
- Register at `/register` and assign a role via admin, or use seeded data.

## Roles
- Admin: full access
- Editor: posts + comments + tags
- Writer: own posts
- SEO Expert: access to admin (extend as needed)

RBAC via `role` middleware and model checks.

## Admin Panel
- URL: `/admin`
- Sections: Dashboard, Posts, Comments, Tags, Users

## Data Model
- Posts: title, slug, excerpt, content, featured_image, status, published_at, meta_data, counts
- Tags: name, slug, color, description
- Comments: user/guest, parent_id, status (pending/approved/spam/trash)

## Comments Behavior
- Guests: name/email required, status = pending
- Authenticated staff (admin, editor, writer, seo-expert): auto-approved
- Others: pending
- Admins/Editors get database notifications on new comments

If notifications table error occurs:
```bash
php artisan migrate
```

## Dev Notes
- Slugs used for route model binding (posts, tags)
- Inertia shared props: `auth.user`, `flash`
- Key layouts: `resources/js/Pages/Layouts/AppLayout.vue`, `AdminLayout.vue`
- Pages live in `resources/js/Pages`

## Scripts
```bash
npm run dev
npm run build
```

## Manual Testing
- Public: `/` → open post → comment (guest and logged-in)
- Admin: create/edit/delete posts, filter/search, moderate comments, manage tags/users

## Troubleshooting
- No notifications table: `php artisan migrate`
- Vite not connecting: run `npm run dev`; set `APP_URL=http://localhost:8000`
- SQLite issues: ensure `database/database.sqlite` exists and is writable
- 404 on admin post edit: make sure admin URLs use the post slug

## Structure
```
app/
  Http/Controllers/Admin/*
  Http/Controllers/BlogController.php
  Http/Middleware/HandleInertiaRequests.php
  Models/{User,Role,Post,Tag,Comment}.php
  Notifications/NewCommentSubmitted.php
resources/js/Pages/
  Blog/{Index,Show}.vue
  Admin/*
  Layouts/{AppLayout,AdminLayout}.vue
resources/views/app.blade.php
routes/web.php
```

## License
MIT (or your preferred license)
