<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminOpportunityController extends Controller
{
    public function index()
    {
        $guides = DB::table('guides')
            ->select('id', 'universite', 'etablissement', 'filiere')
            ->orderBy('universite')
            ->orderBy('filiere')
            ->get();

        $opportunities = DB::table('student_opportunities as opportunities')
            ->join('users', 'users.id', '=', 'opportunities.created_by')
            ->select(
                'opportunities.*',
                'users.name as creator_name',
                DB::raw('(select count(*) from student_opportunity_filieres where opportunity_id = opportunities.id) as target_count')
            )
            ->orderByDesc('opportunities.created_at')
            ->paginate(15);

        return view('admin.opportunities.index', compact('guides', 'opportunities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:10000'],
            'deadline' => ['nullable', 'date'],
            'url' => ['nullable', 'url', 'max:2048'],
            'guide_ids' => ['required', 'array', 'min:1', 'max:100'],
            'guide_ids.*' => ['required', 'integer', 'distinct', Rule::exists('guides', 'id')],
            'is_published' => ['required', 'boolean'],
        ], [
            'guide_ids.required' => 'Sélectionne au moins une filière cible.',
            'guide_ids.min' => 'Sélectionne au moins une filière cible.',
            'guide_ids.*.exists' => 'Une des filières sélectionnées est inconnue.',
        ]);

        DB::transaction(function () use ($validated): void {
            $now = now();
            $opportunityId = DB::table('student_opportunities')->insertGetId([
                'created_by' => Auth::id(),
                'title' => $validated['title'],
                'description' => $validated['description'],
                'deadline' => $validated['deadline'] ?? null,
                'url' => $validated['url'] ?? null,
                'is_published' => (bool) $validated['is_published'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('student_opportunity_filieres')->insert(array_map(
                static fn (int $guideId): array => [
                    'opportunity_id' => $opportunityId,
                    'guide_id' => $guideId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                array_map('intval', $validated['guide_ids'])
            ));
        });

        return redirect()->route('admin.opportunities.index')->with('success', 'L’opportunité a été enregistrée.');
    }

    public function togglePublished(Request $request, int $opportunityId)
    {
        $opportunity = DB::table('student_opportunities')->where('id', $opportunityId)->first();
        abort_unless($opportunity, 404);

        $validated = $request->validate(['is_published' => ['required', 'boolean']]);
        DB::table('student_opportunities')->where('id', $opportunityId)->update([
            'is_published' => (bool) $validated['is_published'],
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.opportunities.index')->with('success', 'La visibilité de l’opportunité a été mise à jour.');
    }

    public function destroy(int $opportunityId)
    {
        DB::table('student_opportunities')->where('id', $opportunityId)->delete();

        return redirect()->route('admin.opportunities.index')->with('success', 'L’opportunité a été supprimée.');
    }
}
