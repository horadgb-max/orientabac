<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AdminForumController extends Controller
{
    public function index()
    {
        $posts = DB::table('student_forum_posts as posts')
            ->join('users', 'users.id', '=', 'posts.user_id')
            ->leftJoin('guides', 'guides.id', '=', 'posts.guide_id')
            ->select('posts.id', 'posts.title', 'posts.body', 'posts.created_at', 'users.name as author_name', 'guides.filiere')
            ->selectSub(
                DB::table('student_forum_replies')->selectRaw('count(*)')
                    ->whereColumn('student_forum_replies.post_id', 'posts.id'),
                'reply_count'
            )
            ->orderByDesc('posts.created_at')
            ->paginate(20);

        $postIds = $posts->getCollection()->pluck('id');
        $repliesByPost = $postIds->isEmpty()
            ? collect()
            : DB::table('student_forum_replies as replies')
                ->join('users', 'users.id', '=', 'replies.user_id')
                ->whereIn('replies.post_id', $postIds)
                ->select('replies.id', 'replies.post_id', 'replies.body', 'replies.created_at', 'users.name as author_name')
                ->orderBy('replies.created_at')
                ->get()
                ->groupBy('post_id');

        return view('admin.forum.index', compact('posts', 'repliesByPost'));
    }

    public function destroyPost(int $postId)
    {
        $post = DB::table('student_forum_posts')->where('id', $postId)->first();
        abort_unless($post, 404);
        DB::table('student_forum_posts')->where('id', $postId)->delete();

        return redirect()->route('admin.forum.index')->with('success', 'Le sujet et ses réponses ont été supprimés.');
    }

    public function destroyReply(int $replyId)
    {
        $reply = DB::table('student_forum_replies')->where('id', $replyId)->first();
        abort_unless($reply, 404);
        DB::table('student_forum_replies')->where('id', $replyId)->delete();

        return redirect()->route('admin.forum.index')->with('success', 'La réponse a été supprimée.');
    }
}
