<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Support\SeriesBac;

class FiliereController extends Controller
{
    // Afficher la liste des filières compatibles avec la série de l'utilisateur (pour l'espace)
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = trim((string) $request->input('search', ''));
        
        $query = DB::table('guides');

        // Si l'utilisateur est connecté, on peut filtrer par sa série (ou laisser la recherche libre)
        if ($user && !empty($user->serie)) {
            SeriesBac::filter($query, $user->serie);
        }

        // Gestion de la barre de recherche
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('filiere', 'like', '%' . $search . '%')
                    ->orWhere('universite', 'like', '%' . $search . '%')
                    ->orWhere('etablissement', 'like', '%' . $search . '%')
                    ->orWhere('bac_recommande', 'like', '%' . $search . '%');
            });
        }

        $filieresCompatibles = $query
            ->orderBy('universite')
            ->orderBy('etablissement')
            ->orderBy('filiere')
            ->get();
        $filieresParUniversite = $filieresCompatibles
            ->groupBy(fn ($filiere) => filled(trim($filiere->universite ?? ''))
                ? trim($filiere->universite)
                : 'Université non renseignée')
            ->sortBy(function ($filieres, $universite) {
                $nom = mb_strtolower($universite);
                $priorite = str_contains($nom, 'abomey') || preg_match('/\buac\b/', $nom) ? '0' : '1';

                return $priorite.$nom;
            });

        // Si l'utilisateur n'est pas connecté, on peut le rediriger vers une vue publique ou lui afficher la liste globale
        // Mais si tu veux que la vue 'espace' s'affiche pour tout le monde avec ou sans filtre :
        return view('espace', compact('filieresCompatibles', 'filieresParUniversite', 'search', 'user'));
    }



    // Sauvegarder les filières cochées par l'utilisateur
    public function sauvegarder(Request $request)
    {
        $user = Auth::user();
        $filieresSelectionnees = $request->input('filieres', []);

        return redirect()->route('selection.filieres')->with('success', 'Vos choix de filières ont été enregistrés avec succès !');
    }

    // 1. Afficher la liste des filières compatibles pour sélection
    public function selection(Request $request)
    {
        $user = Auth::user();
        $serieUser = $user->serie ?? '';
        $search = $request->input('search');

        $query = SeriesBac::filter(DB::table('guides'), $serieUser);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('filiere', 'like', '%' . $search . '%')
                    ->orWhere('universite', 'like', '%' . $search . '%')
                    ->orWhere('etablissement', 'like', '%' . $search . '%');
            });
        }

        $filieres = $query->get();

        return view('selection-filieres', compact('filieres', 'user', 'search'));
    }

    // 2. Traiter la validation des choix et afficher les détails complets
    public function validerSelection(Request $request)
    {
        $user = Auth::user();
        $idsChoisis = $request->input('filieres', []);

        if (empty($idsChoisis)) {
            return back()->with('error', 'Veuillez sélectionner au moins une filière.');
        }

        $filieresDetails = DB::table('guides')
            ->whereIn('id', $idsChoisis)
            ->get();

        return view('details-filieres-choisies', compact('filieresDetails', 'user'));
    }

    // Tableau de correspondance des matières par série
    private function getMatieresParSerie($serie)
    {
        $map = [
            'A1' => [
                'Français',
                'Philosophie',
                'Histoire - Géographie',
                'Langue Vivante 1 (Anglais)',
                'Langue Vivante 2 (Allemand/Espagnol)',
                'Mathématiques',
                'Sciences de la Vie et de la Terre (SVT)',
                'EPS'
            ],
            'A2' => [
                'Français',
                'Philosophie',
                'Histoire - Géographie',
                'Langue Vivante 1 (Anglais)',
                'Langue Vivante 2 (Allemand/Espagnol)',
                'Mathématiques',
                'SVT',
                'EPS'
            ],
            'B' => [
                'Sciences Économiques et Sociales (Économie)',
                'Français',
                'Histoire - Géographie',
                'Philosophie',
                'Anglais (LV1)',
                'Mathématiques',
                'SVT',
                'EPS'
            ],
            'C' => [
                'Mathématiques',
                'Sciences Physiques',
                'Français',
                'Philosophie',
                'Histoire - Géographie',
                'Anglais (LV1)',
                'SVT',
                'EPS'
            ],
            'D' => [
                'SVT (Biologie - Géologie)',
                'Mathématiques',
                'Sciences Physiques',
                'Français',
                'Philosophie',
                'Histoire - Géographie',
                'Anglais (LV1)',
                'EPS'
            ],
            'E' => [
                'Mathématiques',
                'Sciences Physiques',
                'Technologie Industrielle / Pratique',
                'Français',
                'Anglais',
                'Philosophie',
                'EPS'
            ],
            'F1' => [
                'Mathématiques',
                'Sciences Physiques',
                'Construction Mécanique et Dessin Industriel',
                'Fabrication Mécanique / Atelier',
                'Français',
                'Anglais',
                'Philosophie',
                'EPS'
            ],
            'F2' => [
                'Mathématiques',
                'Physiques Appliquées',
                'Électronique générale et pratique',
                'Français',
                'Anglais',
                'Philosophie',
                'Connaissance du monde contemporain',
                'EPS'
            ],
            'F3' => [
                'Mathématiques',
                'Physiques Appliquées',
                'Électrotechnique et courants forts',
                'Français',
                'Anglais',
                'Philosophie',
                'EPS'
            ],
            'F4' => [
                'Mathématiques',
                'Sciences Physiques et RDM',
                'Technologie de construction / Dessin BTP',
                'Français',
                'Anglais',
                'Philosophie',
                'EPS'
            ],
            'G1' => [
                'Français / Correspondance commerciale',
                'Anglais / Bureautique',
                'Économie et Techniques Administratives',
                'Droit',
                'Mathématiques appliquées',
                'EPS'
            ],
            'G2' => [
                'Comptabilité / Gestion financière',
                'Mathématiques financières et générales',
                'Économie d’entreprise',
                'Droit',
                'Français',
                'Anglais',
                'EPS'
            ],
            'G3' => [
                'Techniques de vente / Marketing',
                'Économie commerciale',
                'Droit et législation',
                'Français',
                'Anglais',
                'Mathématiques',
                'EPS'
            ],
        ];

        $serieKey = strtoupper(trim($serie));
        return $map[$serieKey] ?? ['Français', 'Mathématiques', 'Anglais', 'Philosophie', 'Histoire - Géographie', 'EPS'];
    }

    // Afficher le formulaire de saisie des notes adapté à la série
    public function notesForm()
    {
        $user = Auth::user();
        $matieres = $this->getMatieresParSerie($user->serie ?? 'D');

        return view('gestion-notes', compact('user', 'matieres'));
    }

    // Traiter l'enregistrement des notes et rediriger vers le classement
    public function notesStore(Request $request)
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'array'],
            'notes.*' => ['nullable', 'numeric', 'between:0,20'],
        ]);

        $notes = collect($validated['notes'] ?? [])
            ->filter(fn ($note) => $note !== null && trim((string) $note) !== '')
            ->map(fn ($note) => (float) $note)
            ->all();

        if ($notes === []) {
            return back()->withErrors([
                'notes' => 'Saisis au moins une note entre 0 et 20 pour obtenir une estimation.',
            ])->withInput();
        }

        session(['notes_utilisateur' => $notes]);

        return redirect()->route('orientation.classement')
            ->with('success', 'Tes notes ont été enregistrées. Voici une estimation indicative.');
    }

    // Calculer une estimation indicative et afficher les filières compatibles.
    public function calculerEtAfficherResultats(Request $request)
    {
        $user = Auth::user();
        $serieUser = strtoupper(trim($user->serie ?? 'D')); // Ex: 'C' ou 'D'

        $notesSaisies = session('notes_utilisateur', []);

        $filieres = SeriesBac::filter(DB::table('guides'), $serieUser)->get();

        if (empty($notesSaisies)) {
            return redirect()->route('notes.form')->withErrors([
                'notes' => 'Saisis tes notes pour calculer une estimation.',
            ]);
        }

        $resultatsFilieres = [];

        foreach ($filieres as $filiere) {
            $nomFiliereLower = strtolower(trim($filiere->filiere ?? ''));
            $domaineFiliere = strtolower(trim($filiere->domaine ?? $filiere->faculte ?? ''));

            // 1. Détermination dynamique des coefficients (x, y, z) selon la filière et la série
            $coefficients = $this->determinerCoefficientsParFiliere($nomFiliereLower, $domaineFiliere, $serieUser);

            $scoreTotal = 0;
            $coefficientTotal = 0;
            $matieresRenseignees = [];

            foreach ($coefficients as $matiereCible => $coef) {
                $noteTrouvee = null;
                $matiereSaisie = null;

                // Recherche de la note saisie correspondante
                foreach ($notesSaisies as $nomChamp => $valeurNote) {
                    if ($valeurNote !== null && (stripos($nomChamp, $matiereCible) !== false || stripos($matiereCible, $nomChamp) !== false)) {
                        $noteTrouvee = floatval($valeurNote);
                        $matiereSaisie = $nomChamp;
                        break;
                    }
                }

                // Une matière non saisie n'est pas comptée comme une note de zéro.
                if ($noteTrouvee === null) {
                    continue;
                }

                $scoreTotal += ($noteTrouvee * $coef);
                $coefficientTotal += $coef;
                $matieresRenseignees[] = $matiereSaisie;
            }

            // Les coefficients sont internes au projet; ce n'est pas le classement officiel.
            $moyenneFiliere = $coefficientTotal > 0 ? round($scoreTotal / $coefficientTotal, 2) : null;

            $resultatsFilieres[] = [
                'filiere_obj' => $filiere,
                'score' => $moyenneFiliere,
                'matieres_renseignees' => array_values(array_unique($matieresRenseignees)),
                'matieres_attendues' => array_keys($coefficients),
            ];
        }

        // Les filières sans matière correspondante restent en bas, sans faux score nul.
        usort($resultatsFilieres, function ($a, $b) {
            if ($a['score'] === null) {
                return $b['score'] === null ? 0 : 1;
            }

            if ($b['score'] === null) {
                return -1;
            }

            return $b['score'] <=> $a['score'];
        });

        return view('resultats-orientation', compact('resultatsFilieres', 'user'));
    }

    private function determinerCoefficientsParFiliere($filiere, $domaine, $serie)
    {
        $texteCible = $filiere . ' ' . $domaine;

        // --- CAS 1 : SANTÉ / MÉDECINE ---
        if (str_contains($texteCible, 'méd') || str_contains($texteCible, 'santé') || str_contains($texteCible, 'soin') || str_contains($texteCible, 'pharma')) {
            if ($serie === 'D') {
                return ['SVT' => 5, 'Mathématiques' => 4, 'Sciences Physiques' => 4]; // Total 13
            } elseif ($serie === 'C') {
                return ['SVT' => 2, 'Mathématiques' => 6, 'Sciences Physiques' => 5]; // Total 13
            }
        }

        // --- CAS 2 : INFORMATIQUE / GÉNIE / TECHNOLOGIE (EPAC / IFRI) ---
        if (str_contains($texteCible, 'informatique') || str_contains($texteCible, 'génie') || str_contains($texteCible, 'polytechnique') || str_contains($texteCible, 'civil')) {
            if ($serie === 'C') {
                return ['Mathématiques' => 6, 'Sciences Physiques' => 5, 'Français' => 2];
            } else {
                return ['Mathématiques' => 5, 'Sciences Physiques' => 5, 'SVT' => 3];
            }
        }

        // --- CAS 3 : SCIENCES ÉCONOMIQUES / GESTION (FASEG / ENEAM) ---
        if (str_contains($texteCible, 'éco') || str_contains($texteCible, 'gestion') || str_contains($texteCible, 'comptab') || str_contains($texteCible, 'finance')) {
            return ['Mathématiques' => 4, 'Français' => 3, 'Histoire' => 2];
        }

        // --- CAS 4 : DROIT / LETTRES / SCIENCES HUMAINES (FLASH / FADESP) ---
        if (str_contains($texteCible, 'droit') || str_contains($texteCible, 'lettre') || str_contains($texteCible, 'anglais') || str_contains($texteCible, 'sociologie')) {
            return ['Français' => 4, 'Philosophie' => 3, 'Histoire' => 3];
        }

        // --- RÈGLE GÉNÉRALE SCIENTIFIQUE PAR DÉFAUT ---
        if ($serie === 'C') {
            return ['Mathématiques' => 5, 'Sciences Physiques' => 4, 'Français' => 2];
        } else {
            return ['SVT' => 4, 'Mathématiques' => 3, 'Sciences Physiques' => 3];
        }
    }
}
