<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Support\SeriesBac;

class DashboardController extends Controller
{
    public function index()
    {
        // Récupérer l'utilisateur connecté
        $user = Auth::user();

        // Récupérer les filières de la table guides qui correspondent à la série de l'utilisateur
        $filieresCompatibles = SeriesBac::filter(DB::table('guides'), $user->serie)->get();

        // Récupérer les métiers d'avenir pour le carrousel
        $metiers = DB::table('metiers_avenir')->get();

        // La progression reflète l'état réellement enregistré dans le suivi étudiant.
        $studentFollowup = DB::table('student_followups')
            ->where('user_id', $user->id)
            ->first();
        if (!$studentFollowup) {
            $followupProgress = 0;
        } elseif (!$studentFollowup->has_made_official_choices) {
            $followupProgress = 50;
        } else {
            $totalTasks = DB::table('student_followup_tasks')
                ->where('student_followup_id', $studentFollowup->id)
                ->count();
            $completedTasks = DB::table('student_followup_tasks')
                ->where('student_followup_id', $studentFollowup->id)
                ->where('is_completed', true)
                ->count();
            $followupProgress = $totalTasks > 0
                ? 50 + (int) round(($completedTasks / $totalTasks) * 50)
                : 50;
        }

        // Transmettre $metiers en plus à la vue
        return view('dashboard', compact('user', 'filieresCompatibles', 'metiers', 'studentFollowup', 'followupProgress'));
    }
}
