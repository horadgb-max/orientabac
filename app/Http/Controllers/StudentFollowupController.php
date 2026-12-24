<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentFollowupController extends Controller
{
    private const TRACKING_STATUSES = [
        'choices_saved' => 'Choix enregistrés',
        'waiting_results' => 'Résultat en attente',
        'admitted' => 'Admis',
        'not_admitted' => 'Non retenu',
        'to_check' => 'À vérifier sur ApresMonBac',
    ];

    private const DEFAULT_TASKS = [
        'Vérifier mes résultats et mon dossier sur ApresMonBac',
        'Noter les dates importantes communiquées par les établissements',
        'Préparer les pièces demandées par les établissements',
        'Confirmer les démarches d’inscription auprès de l’établissement',
    ];

    public function index()
    {
        $followup = DB::table('student_followups')
            ->where('user_id', Auth::id())
            ->first();

        return view('suivi.index', compact('followup'));
    }

    public function saveStatus(Request $request)
    {
        $validated = $request->validate([
            'has_made_choices' => ['required', Rule::in(['yes', 'no'])],
        ]);

        $hasMadeChoices = $validated['has_made_choices'] === 'yes';

        if (!$hasMadeChoices) {
            $this->saveFollowup(false, []);

            return redirect()->route('student-followup.space')->with(
                'success',
                'Ton espace étudiant est prêt. Tu pourras enregistrer tes filières après tes choix sur ApresMonBac.'
            );
        }

        $followup = DB::table('student_followups')->where('user_id', Auth::id())->first();
        $selectedIds = $followup
            ? DB::table('student_followup_filieres')
                ->where('student_followup_id', $followup->id)
                ->pluck('guide_id')
                ->map(fn ($id) => (int) $id)
                ->all()
            : [];

        session([
            'student_followup_has_choices' => true,
            'student_followup_guide_ids' => $selectedIds,
        ]);

        return redirect()->route('student-followup.filieres');
    }

    public function filieres(Request $request)
    {
        if (!session('student_followup_has_choices')) {
            return redirect()->route('student-followup.index');
        }

        $search = trim((string) $request->query('q', ''));
        $filieres = DB::table('guides')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('filiere', 'like', '%'.$search.'%')
                        ->orWhere('universite', 'like', '%'.$search.'%')
                        ->orWhere('etablissement', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('universite')
            ->orderBy('etablissement')
            ->orderBy('filiere')
            ->paginate(25)
            ->withQueryString();

        $selectedIds = session('student_followup_guide_ids', []);
        $selectedFilieres = $selectedIds === []
            ? collect()
            : DB::table('guides')->whereIn('id', $selectedIds)->orderBy('filiere')->get();

        return view('suivi.filieres', compact('filieres', 'selectedFilieres', 'selectedIds', 'search'));
    }

    public function addFiliere(Request $request, int $guideId)
    {
        if (!session('student_followup_has_choices')) {
            return redirect()->route('student-followup.index');
        }

        abort_unless(DB::table('guides')->where('id', $guideId)->exists(), 404);

        $selectedIds = array_map('intval', session('student_followup_guide_ids', []));
        $selectedIds[] = $guideId;
        $selectedIds = array_values(array_unique($selectedIds));
        session(['student_followup_guide_ids' => $selectedIds]);

        return redirect()->route('student-followup.filieres', array_filter(['q' => $request->input('q')]))
            ->with('success', 'Filière ajoutée à ta liste.');
    }

    public function removeFiliere(Request $request, int $guideId)
    {
        $selectedIds = array_map('intval', session('student_followup_guide_ids', []));
        $selectedIds = array_values(array_diff($selectedIds, [$guideId]));
        session(['student_followup_guide_ids' => $selectedIds]);

        return redirect()->route('student-followup.filieres', array_filter(['q' => $request->input('q')]))
            ->with('success', 'Filière retirée de ta liste.');
    }

    public function complete()
    {
        if (!session('student_followup_has_choices')) {
            return redirect()->route('student-followup.index');
        }

        $selectedIds = array_values(array_unique(array_map('intval', session('student_followup_guide_ids', []))));
        $validCount = DB::table('guides')->whereIn('id', $selectedIds)->count();

        if ($selectedIds === [] || $validCount !== count($selectedIds)) {
            return redirect()->route('student-followup.filieres')->withErrors([
                'filieres' => 'Ajoute au moins une filière valide à ta liste.',
            ]);
        }

        $this->saveFollowup(true, $selectedIds);
        session()->forget(['student_followup_has_choices', 'student_followup_guide_ids']);

        return redirect()->route('student-followup.space')->with(
            'success',
            'Tes filières ont été enregistrées. Bienvenue dans ton espace étudiant.'
        );
    }

    public function space()
    {
        $followup = DB::table('student_followups')->where('user_id', Auth::id())->first();

        if (!$followup) {
            return redirect()->route('student-followup.index');
        }

        $filieres = DB::table('student_followup_filieres')
            ->join('guides', 'guides.id', '=', 'student_followup_filieres.guide_id')
            ->where('student_followup_filieres.student_followup_id', $followup->id)
            ->select(
                'guides.*',
                'student_followup_filieres.tracking_status',
                'student_followup_filieres.student_note',
                'student_followup_filieres.status_updated_at'
            )
            ->orderBy('guides.filiere')
            ->get();

        if ($followup->has_made_official_choices) {
            $this->ensureDefaultTasks((int) $followup->id);
        }

        $tasks = DB::table('student_followup_tasks')
            ->where('student_followup_id', $followup->id)
            ->orderBy('id')
            ->get();
        $completedTaskCount = $tasks->where('is_completed', 1)->count();

        $opportunities = collect();
        if ($followup->has_made_official_choices && $filieres->isNotEmpty()) {
            $opportunities = DB::table('student_opportunities as opportunities')
                ->join('student_opportunity_filieres as targets', 'targets.opportunity_id', '=', 'opportunities.id')
                ->whereIn('targets.guide_id', $filieres->pluck('id')->all())
                ->where('opportunities.is_published', true)
                ->where(fn ($query) => $query->whereNull('opportunities.deadline')->orWhereDate('opportunities.deadline', '>=', today()))
                ->select('opportunities.*')
                ->distinct()
                ->orderByDesc('opportunities.created_at')
                ->get();
        }

        $user = Auth::user();
        $trackingStatuses = self::TRACKING_STATUSES;

        return view('suivi.espace-etudiant', compact('followup', 'filieres', 'tasks', 'completedTaskCount', 'opportunities', 'trackingStatuses', 'user'));
    }

    public function updateFiliere(Request $request, int $guideId)
    {
        $followup = DB::table('student_followups')->where('user_id', Auth::id())->first();

        if (!$followup || !$followup->has_made_official_choices) {
            return redirect()->route('student-followup.index');
        }

        $assignment = DB::table('student_followup_filieres')
            ->where('student_followup_id', $followup->id)
            ->where('guide_id', $guideId)
            ->first();
        abort_unless($assignment, 404);

        $statusKey = 'tracking_status.'.$guideId;
        $noteKey = 'student_note.'.$guideId;
        $validated = $request->validate([
            $statusKey => ['required', Rule::in(array_keys(self::TRACKING_STATUSES))],
            $noteKey => ['nullable', 'string', 'max:2000'],
        ]);

        DB::table('student_followup_filieres')
            ->where('id', $assignment->id)
            ->update([
                'tracking_status' => data_get($validated, $statusKey),
                'student_note' => trim((string) data_get($validated, $noteKey, '')) ?: null,
                'status_updated_at' => now(),
                'updated_at' => now(),
            ]);

        return redirect()->route('student-followup.space')->with('success', 'Le suivi de cette filière a été mis à jour.');
    }

    public function toggleTask(Request $request, int $taskId)
    {
        $followup = DB::table('student_followups')->where('user_id', Auth::id())->first();

        if (!$followup) {
            return redirect()->route('student-followup.index');
        }

        $validated = $request->validate(['is_completed' => ['required', 'boolean']]);
        $task = DB::table('student_followup_tasks')
            ->where('id', $taskId)
            ->where('student_followup_id', $followup->id)
            ->first();
        abort_unless($task, 404);

        $isCompleted = (bool) $validated['is_completed'];
        DB::table('student_followup_tasks')->where('id', $task->id)->update([
            'is_completed' => $isCompleted,
            'completed_at' => $isCompleted ? now() : null,
            'updated_at' => now(),
        ]);

        return redirect()->route('student-followup.space')->with('success', 'Ta checklist a été mise à jour.');
    }

    private function saveFollowup(bool $hasMadeChoices, array $guideIds): void
    {
        DB::transaction(function () use ($hasMadeChoices, $guideIds): void {
            $now = now();
            $followup = DB::table('student_followups')->where('user_id', Auth::id())->first();

            if ($followup) {
                DB::table('student_followups')->where('id', $followup->id)->update([
                    'has_made_official_choices' => $hasMadeChoices,
                    'updated_at' => $now,
                ]);
                $followupId = $followup->id;
            } else {
                $followupId = DB::table('student_followups')->insertGetId([
                    'user_id' => Auth::id(),
                    'has_made_official_choices' => $hasMadeChoices,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $guideIds = array_values(array_unique(array_map('intval', $guideIds)));
            $existingIds = DB::table('student_followup_filieres')
                ->where('student_followup_id', $followupId)
                ->pluck('guide_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $idsToRemove = array_values(array_diff($existingIds, $hasMadeChoices ? $guideIds : []));
            if ($idsToRemove !== []) {
                DB::table('student_followup_filieres')
                    ->where('student_followup_id', $followupId)
                    ->whereIn('guide_id', $idsToRemove)
                    ->delete();
            }

            if (!$hasMadeChoices) {
                DB::table('student_followup_tasks')->where('student_followup_id', $followupId)->delete();
            }

            if ($hasMadeChoices && $guideIds !== []) {
                $newGuideIds = array_values(array_diff($guideIds, $existingIds));
                if ($newGuideIds !== []) {
                    DB::table('student_followup_filieres')->insert(array_map(
                    static fn (int $guideId): array => [
                        'student_followup_id' => $followupId,
                        'guide_id' => $guideId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                    $newGuideIds
                    ));
                }

                $this->ensureDefaultTasks($followupId);
            }
        });
    }

    private function ensureDefaultTasks(int $followupId): void
    {
        $now = now();

        foreach (self::DEFAULT_TASKS as $label) {
            DB::table('student_followup_tasks')->insertOrIgnore([
                'student_followup_id' => $followupId,
                'label' => $label,
                'is_completed' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
