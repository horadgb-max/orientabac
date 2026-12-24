<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'students' => DB::table('users')->count(),
            'discussions' => DB::table('student_forum_posts')->count(),
            'published_opportunities' => DB::table('student_opportunities')->where('is_published', true)->count(),
            'draft_opportunities' => DB::table('student_opportunities')->where('is_published', false)->count(),
        ];

        $recentPosts = DB::table('student_forum_posts as posts')
            ->join('users', 'users.id', '=', 'posts.user_id')
            ->select('posts.id', 'posts.title', 'posts.created_at', 'users.name as author_name')
            ->orderByDesc('posts.created_at')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentPosts'));
    }
}
