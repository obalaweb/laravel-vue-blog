<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use App\Models\Comment;
use App\Models\User;
use App\Notifications\NewCommentSubmitted;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::published()
            ->with(['user', 'tags'])
            ->when($request->tag, function ($query, $tag) {
                $query->whereHas('tags', function ($q) use ($tag) {
                    $q->where('slug', $tag);
                });
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        $tags = Tag::withCount('posts')->orderBy('posts_count', 'desc')->limit(20)->get();

        return Inertia::render('Blog/Index', [
            'posts' => $posts,
            'tags' => $tags,
            'filters' => $request->only(['search', 'tag']),
        ]);
    }

    public function show(Post $post)
    {
        if ($post->status !== 'published' || !$post->published_at || $post->published_at > now()) {
            abort(404);
        }

        // Increment view count
        $post->increment('views_count');

        $post->load(['user', 'tags', 'approvedComments.replies', 'approvedComments.user']);

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->whereHas('tags', function ($query) use ($post) {
                $query->whereIn('tags.id', $post->tags->pluck('id'));
            })
            ->with(['user', 'tags'])
            ->limit(3)
            ->get();

        return Inertia::render('Blog/Show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function storeComment(Request $request, Post $post)
    {
        $rules = [
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id',
        ];

        if (!auth()->check()) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|email|max:255';
        } else {
            // For authenticated users, these are populated from the account
            $rules['name'] = 'nullable|string|max:255';
            $rules['email'] = 'nullable|email|max:255';
        }

        $request->validate($rules);

        $user = auth()->user();
        $isStaff = $user && in_array(optional($user->role)->slug, ['admin', 'editor', 'writer', 'seo-expert']);

        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => $user?->id,
            'parent_id' => $request->parent_id,
            'name' => $request->name ?? $user?->name,
            'email' => $request->email ?? $user?->email,
            'content' => $request->content,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status' => $isStaff ? 'approved' : 'pending',
        ]);

        // Notify admins and editors
        User::whereHas('role', function ($q) {
            $q->whereIn('slug', ['admin', 'editor']);
        })->get()->each(function (User $user) use ($comment) {
            $user->notify(new NewCommentSubmitted($comment->load('post', 'user')));
        });

        return back()->with('success', auth()->check()
            ? 'Your comment has been posted.'
            : 'Thanks! Your comment is awaiting moderation.');
    }
}
