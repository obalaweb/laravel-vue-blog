<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CommentsController extends Controller
{
    public function index(Request $request)
    {
        $query = Comment::with(['post', 'user', 'parent'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by post
        if ($request->filled('post_id')) {
            $query->where('post_id', $request->post_id);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('content', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $comments = $query->paginate(15)->withQueryString();

        $posts = Post::select('id', 'title')->orderBy('title')->get();

        return Inertia::render('Admin/Comments/Index', [
            'comments' => $comments,
            'posts' => $posts,
            'filters' => $request->only(['status', 'post_id', 'search'])
        ]);
    }

    public function show(Comment $comment)
    {
        $comment->load(['post', 'user', 'parent', 'replies']);

        return Inertia::render('Admin/Comments/Show', [
            'comment' => $comment
        ]);
    }

    public function update(Request $request, Comment $comment)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,spam,trash',
            'content' => 'required|string|max:1000'
        ]);

        $comment->update([
            'status' => $request->status,
            'content' => $request->content
        ]);

        return redirect()->back()->with('success', 'Comment updated successfully.');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return redirect()->route('admin.comments.index')
            ->with('success', 'Comment deleted successfully.');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,spam,trash,delete',
            'comment_ids' => 'required|array',
            'comment_ids.*' => 'exists:comments,id'
        ]);

        $commentIds = $request->comment_ids;

        switch ($request->action) {
            case 'approve':
                Comment::whereIn('id', $commentIds)->update(['status' => 'approved']);
                $message = 'Comments approved successfully.';
                break;
            case 'spam':
                Comment::whereIn('id', $commentIds)->update(['status' => 'spam']);
                $message = 'Comments marked as spam.';
                break;
            case 'trash':
                Comment::whereIn('id', $commentIds)->update(['status' => 'trash']);
                $message = 'Comments moved to trash.';
                break;
            case 'delete':
                Comment::whereIn('id', $commentIds)->delete();
                $message = 'Comments deleted successfully.';
                break;
        }

        return redirect()->back()->with('success', $message);
    }
}
