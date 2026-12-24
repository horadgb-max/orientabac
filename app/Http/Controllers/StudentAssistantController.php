<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StudentAssistantController extends Controller
{
    private const STATUS_LABELS = [
        'choices_saved' => 'Choix enregistrés',
        'waiting_results' => 'Résultat en attente',
        'admitted' => 'Admis',
        'not_admitted' => 'Non retenu',
        'to_check' => 'À vérifier sur ApresMonBac',
    ];

    public function index()
    {
        return view('suivi.assistant');
    }

    public function reply(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:1000'],
        ]);

        $question = Str::lower(Str::ascii(trim($validated['question'])));
        $followup = DB::table('student_followups')->where('user_id', Auth::id())->first();
        $filieres = $followup && $followup->has_made_official_choices
            ? DB::table('student_followup_filieres')
                ->join('guides', 'guides.id', '=', 'student_followup_filieres.guide_id')
                ->where('student_followup_filieres.student_followup_id', $followup->id)
                ->select('guides.filiere', 'guides.universite', 'guides.etablissement', 'guides.debouches', 'student_followup_filieres.tracking_status')
                ->orderBy('guides.filiere')
                ->get()
            : collect();

        if ((str_contains($question, 'filiere') || str_contains($question, 'choix'))
            && !str_contains($question, 'statut')
            && !str_contains($question, 'resultat')
            && !str_contains($question, 'admi')
            && !str_contains($question, 'opportun')
            && !str_contains($question, 'demarche')
            && !str_contains($question, 'document')
            && !str_contains($question, 'inscription')
            && !str_contains($question, 'checklist')) {
            $answer = $filieres->isEmpty()
                ? 'Tu n’as pas encore enregistré de filière dans ton suivi. Fais tes choix sur ApresMonBac, puis enregistre-les dans ton espace étudiant.'
                : "Voici tes filières enregistrées :\n".$filieres->map(fn ($item) => '• '.$item->filiere.' — '.$item->universite.' / '.$item->etablissement)->implode("\n");
        } elseif (str_contains($question, 'admi') || str_contains($question, 'resultat') || str_contains($question, 'statut')) {
            $answer = $filieres->isEmpty()
                ? 'Je ne vois pas encore de filière dans ton suivi. Enregistre d’abord tes choix pour que je puisse les résumer.'
                : "Voici les statuts que tu as saisis :\n".$filieres->map(fn ($item) => '• '.$item->filiere.' : '.(self::STATUS_LABELS[$item->tracking_status] ?? 'À vérifier'))->implode("\n")."\n\nCes informations ne viennent pas d’ApresMonBac. Vérifie tes résultats sur la plateforme officielle.";
        } elseif (str_contains($question, 'opportun') || str_contains($question, 'bourse') || str_contains($question, 'stage')) {
            $opportunities = $filieres->isEmpty() ? collect() : DB::table('student_opportunities as opportunities')
                ->join('student_opportunity_filieres as targets', 'targets.opportunity_id', '=', 'opportunities.id')
                ->whereIn('targets.guide_id', DB::table('student_followup_filieres')->where('student_followup_id', $followup->id)->select('guide_id'))
                ->where('opportunities.is_published', true)
                ->where(fn ($query) => $query->whereNull('opportunities.deadline')->orWhereDate('opportunities.deadline', '>=', today()))
                ->select('opportunities.title', 'opportunities.deadline')
                ->distinct()
                ->orderBy('opportunities.deadline')
                ->get();

            $answer = $opportunities->isEmpty()
                ? 'Je ne vois pas encore d’opportunité publiée pour tes filières. Consulte ton espace étudiant plus tard; l’administration y publiera les offres ciblées.'
                : "Opportunités disponibles pour tes filières :\n".$opportunities->map(fn ($item) => '• '.$item->title.($item->deadline ? ' — date limite : '.\Illuminate\Support\Carbon::parse($item->deadline)->format('d/m/Y') : ''))->implode("\n");
        } elseif (str_contains($question, 'demarche') || str_contains($question, 'reste') || str_contains($question, 'checklist') || str_contains($question, 'document') || str_contains($question, 'inscription') || str_contains($question, 'dossier')) {
            $tasks = $followup ? DB::table('student_followup_tasks')->where('student_followup_id', $followup->id)->get() : collect();
            $answer = $tasks->isEmpty()
                ? 'Commence par enregistrer tes choix dans le suivi. Ensuite, tu pourras organiser tes démarches. Les pièces et dates exactes doivent être confirmées auprès de l’établissement.'
                : "Voici ta checklist :\n".$tasks->map(fn ($task) => ($task->is_completed ? '[x] ' : '[ ] ').$task->label)->implode("\n")."\n\nLes pièces et dates exactes doivent être confirmées auprès de l’établissement.";
        } elseif (str_contains($question, 'forum') || str_contains($question, 'discut')) {
            $answer = 'Tu peux échanger avec les autres étudiants dans le forum Orientabac : '.route('forum.index');
        } elseif (str_contains($question, 'metier') || str_contains($question, 'debouche')) {
            $answer = $filieres->isEmpty()
                ? 'Enregistre tes filières pour que je puisse te rappeler leurs débouchés disponibles dans le guide.'
                : "Débouchés mentionnés dans ton guide pour tes filières :\n".$filieres->map(fn ($item) => '• '.$item->filiere.' : '.($item->debouches ?: 'Aucun débouché renseigné dans le guide.'))->implode("\n");
        } else {
            $answer = 'Je suis le prototype local d’Orientabac, sans service IA externe. Je peux résumer tes filières, les statuts que tu as saisis, les opportunités publiées et ta checklist. Pour les résultats, les échéances et les consignes officielles, vérifie toujours auprès d’ApresMonBac et de l’établissement.';
        }

        return response()->json(['answer' => $answer]);
    }
}
