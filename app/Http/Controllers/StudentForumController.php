<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentForumController extends Controller
{
    public function index()
    {
        $followup = DB::table('student_followups')->where('user_id', Auth::id())->first();
        $selectedGuides = $followup && $followup->has_made_official_choices
            ? DB::table('student_followup_filieres')
                ->join('guides', 'guides.id', '=', 'student_followup_filieres.guide_id')
                ->where('student_followup_filieres.student_followup_id', $followup->id)
                ->select('guides.id', 'guides.filiere', 'guides.universite')
                ->orderBy('guides.filiere')
                ->get()
            : collect();

        $posts = DB::table('student_forum_posts as posts')
            ->join('users', 'users.id', '=', 'posts.user_id')
            ->leftJoin('guides', 'guides.id', '=', 'posts.guide_id')
            ->select(
                'posts.id', 'posts.user_id', 'posts.title', 'posts.body', 'posts.created_at',
                'users.name as author_name', 'guides.filiere', 'guides.universite'
            )
            ->selectSub(
                DB::table('student_forum_replies')->selectRaw('count(*)')
                    ->whereColumn('student_forum_replies.post_id', 'posts.id'),
                'reply_count'
            )
            ->orderByDesc('posts.created_at')
            ->paginate(15);

        return view('forum.index', compact('posts', 'selectedGuides'));
    }

    public function storePost(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:6000'],
            'guide_id' => ['nullable', 'integer', Rule::exists('guides', 'id')],
        ]);

        if (!empty($validated['guide_id'])) {
            $ownsGuide = DB::table('student_followup_filieres')
                ->join('student_followups', 'student_followups.id', '=', 'student_followup_filieres.student_followup_id')
                ->where('student_followups.user_id', Auth::id())
                ->where('student_followup_filieres.guide_id', $validated['guide_id'])
                ->exists();
            abort_unless($ownsGuide, 403, 'Tu peux associer un sujet uniquement à une de tes filières suivies.');
        }

        $postId = DB::table('student_forum_posts')->insertGetId([
            'user_id' => Auth::id(),
            'guide_id' => $validated['guide_id'] ?? null,
            'title' => trim($validated['title']),
            'body' => trim($validated['body']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('forum.show', $postId)->with('success', 'Ton sujet a été publié.');
    }

    public function show(int $postId)
    {
        $post = DB::table('student_forum_posts as posts')
            ->join('users', 'users.id', '=', 'posts.user_id')
            ->leftJoin('guides', 'guides.id', '=', 'posts.guide_id')
            ->where('posts.id', $postId)
            ->select('posts.*', 'users.name as author_name', 'guides.filiere', 'guides.universite')
            ->first();
        abort_unless($post, 404);

        $replies = DB::table('student_forum_replies as replies')
            ->join('users', 'users.id', '=', 'replies.user_id')
            ->where('replies.post_id', $postId)
            ->select('replies.*', 'users.name as author_name')
            ->orderBy('replies.created_at')
            ->get();

        $canModerate = $this->isAdmin();

        return view('forum.show', compact('post', 'replies', 'canModerate'));
    }

    public function storeReply(Request $request, int $postId)
    {
        abort_unless(DB::table('student_forum_posts')->where('id', $postId)->exists(), 404);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:4000'],
        ]);

        DB::table('student_forum_replies')->insert([
            'post_id' => $postId,
            'user_id' => Auth::id(),
            'body' => trim($validated['body']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('forum.show', $postId)->with('success', 'Ta réponse a été publiée.');
    }

    public function destroyPost(int $postId)
    {
        $post = DB::table('student_forum_posts')->where('id', $postId)->first();
        abort_unless($post, 404);
        abort_unless((int) $post->user_id === (int) Auth::id() || $this->isAdmin(), 403);

        DB::table('student_forum_posts')->where('id', $postId)->delete();

        return redirect()->route('forum.index')->with('success', 'Le sujet a été supprimé.');
    }

    public function destroyReply(int $replyId)
    {
        $reply = DB::table('student_forum_replies')->where('id', $replyId)->first();
        abort_unless($reply, 404);
        abort_unless((int) $reply->user_id === (int) Auth::id() || $this->isAdmin(), 403);

        DB::table('student_forum_replies')->where('id', $replyId)->delete();

        return redirect()->route('forum.show', $reply->post_id)->with('success', 'La réponse a été supprimée.');
    }

    private function isAdmin(): bool
    {
        $email = strtolower((string) Auth::user()?->email);

        return $email !== '' && in_array($email, config('orientabac.admin_emails', []), true);
    }
}
