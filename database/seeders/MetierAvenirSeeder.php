<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetierAvenirSeeder extends Seeder
{
    public function run(): void
    {
        $table = DB::table('metiers_avenir');

        $now = now();

        $metiers = [
            [
                'titre' => 'Intelligence Artificielle & Data Science',
                'description' => 'Conception d’algorithmes, analyse de données massives et automatisation intelligente.',
                'secteur' => 'Numérique & Tech',
                'ecoles' => 'EPAC, UAC, écoles spécialisées en informatique',
            ],
            [
                'titre' => 'Énergies Renouvelables & Transition Écologique',
                'description' => 'Ingénierie solaire, éolienne et gestion durable des ressources énergétiques.',
                'secteur' => 'Environnement & Industrie',
                'ecoles' => 'INSTi Lokossa, Facultés des Sciences et Techniques',
            ],
            [
                'titre' => 'Agro-industrie & Sécurité Alimentaire',
                'description' => 'Transformation des produits agricoles, innovation et gestion de la chaîne de production.',
                'secteur' => 'Agriculture & Agroalimentaire',
                'ecoles' => 'FSA (Faculté des Sciences Agronomiques), universités nationales',
            ],
            [
                'titre' => 'Cybersécurité & Réseaux',
                'description' => 'Protection des systèmes informatiques et sécurisation des données sensibles des entreprises.',
                'secteur' => 'Sécurité Numérique',
                'ecoles' => 'Instituts de technologie et universités partenaires',
            ],
        ];

        $debouchesDuGuide = [
            ['Agent de santé communautaire', 'Santé publique', 'Santé publique polyvalente', 'IRSP, Université d’Abomey-Calavi'],
            ['Responsable de surveillance épidémiologique', 'Santé publique', 'Santé publique polyvalente', 'IRSP, Université d’Abomey-Calavi'],
            ['Attaché de recherche en santé', 'Santé publique', 'Santé publique polyvalente', 'IRSP, Université d’Abomey-Calavi'],
            ['Assistant en planification, suivi et évaluation en santé', 'Santé publique', 'Santé publique polyvalente', 'IRSP, Université d’Abomey-Calavi'],
            ['Agent d’hygiène et d’assainissement du milieu', 'Santé publique', 'Santé publique polyvalente', 'IRSP, Université d’Abomey-Calavi'],
            ['Médecin généraliste', 'Santé', 'Médecine Générale', 'Faculté des Sciences de la Santé, Université d’Abomey-Calavi'],
            ['Technicien de laboratoire des centres de santé', 'Santé', 'Analyse Biomédicale', 'École Polytechnique d’Abomey-Calavi (EPAC)'],
            ['Infirmier diplômé d’État', 'Santé', 'Soins Infirmiers', 'IFSIO, Université de Parakou'],
            ['Sage-femme diplômée d’État', 'Santé', 'Soins obstétricaux', 'IFSIO, Université de Parakou'],
            ['Hydrologue', 'Eau et environnement', 'Hydrologie quantitative et Gestion intégrée des Ressources', 'Institut National de l’Eau, Université d’Abomey-Calavi'],
            ['Hydrogéologue', 'Eau et environnement', 'Hydrologie quantitative et Gestion intégrée des Ressources', 'Institut National de l’Eau, Université d’Abomey-Calavi'],
            ['Chimiste des eaux', 'Eau et environnement', 'Hydrologie quantitative et Gestion intégrée des Ressources', 'Institut National de l’Eau, Université d’Abomey-Calavi'],
            ['Écohydrologue', 'Eau et environnement', 'Hydrologie quantitative et Gestion intégrée des Ressources', 'Institut National de l’Eau, Université d’Abomey-Calavi'],
            ['Hydrogéophysicien', 'Eau et environnement', 'Hydrologie quantitative et Gestion intégrée des Ressources', 'Institut National de l’Eau, Université d’Abomey-Calavi'],
            ['Spécialiste en géomatique', 'Géomatique et urbanisme', 'Géomatique et Environnement', 'Institut de Cadre de Vie, Université d’Abomey-Calavi'],
            ['Spécialiste en planification des espaces urbains', 'Géomatique et urbanisme', 'Planification et Gestion des espaces urbains et ruraux', 'Institut de Cadre de Vie, Université d’Abomey-Calavi'],
            ['Gestionnaire des forêts et parcours naturels', 'Agriculture et environnement', 'Aménagement et Gestion des Forêts et Parcours Naturels', 'Faculté d’Agronomie, Université de Parakou'],
            ['Conseiller agricole', 'Agriculture', 'Aménagement et Gestion des Ressources Naturelles', 'Faculté d’Agronomie, Université de Parakou'],
            ['Entrepreneur agricole', 'Agriculture', 'Aménagement et Gestion des Ressources Naturelles', 'Faculté d’Agronomie, Université de Parakou'],
            ['Technicien en gestion des aires protégées', 'Agriculture et environnement', 'Aménagement et Gestion des Ressources Naturelles', 'Faculté d’Agronomie, Université de Parakou'],
            ['Contrôleur des travaux d’aménagement hydro-agricole', 'Eau et agriculture', 'Hydrologie quantitative et Gestion intégrée des Ressources', 'Institut National de l’Eau, Université d’Abomey-Calavi'],
            ['Inspecteur des impôts', 'Administration et finances', 'Administration des Finances', 'École Nationale d’Administration, Université d’Abomey-Calavi'],
            ['Inspecteur du travail et de la sécurité sociale', 'Administration', 'Administration Générale', 'École Nationale d’Administration, Université d’Abomey-Calavi'],
            ['Responsable des marchés publics', 'Administration et finances', 'Administration des Finances', 'École Nationale d’Administration, Université d’Abomey-Calavi'],
            ['Développeur d’applications métiers', 'Numérique et informatique', 'Génie Logiciel', 'Institut de Formation et de Recherche en Informatique (IFRI)'],
            ['Développeur de solutions domotiques', 'Numérique et informatique', 'Systèmes embarqués et Internet des Objets (SEIoT)', 'Institut de Formation et de Recherche en Informatique (IFRI)'],
            ['Ingénieur logiciel', 'Numérique et informatique', 'Génie Logiciel', 'Institut de Formation et de Recherche en Informatique (IFRI)'],
            ['Administrateur de réseau', 'Numérique et informatique', 'Informatique de Gestion', 'Institut Universitaire de Technologie, Université de Parakou'],
            ['Community manager', 'Communication et médias', 'Journalisme', 'ENSTIC, Université d’Abomey-Calavi'],
            ['Designer sonore', 'Culture et audiovisuel', 'Musique et Musicologie', 'INMAAC, Université d’Abomey-Calavi'],
            ['Scénariste', 'Culture et audiovisuel', 'Cinéma et Audiovisuel', 'INMAAC, Université d’Abomey-Calavi'],
            ['Monteur image', 'Culture et audiovisuel', 'Cinéma et Audiovisuel', 'INMAAC, Université d’Abomey-Calavi'],
            ['Spécialiste en ingénierie de formation', 'Éducation et formation', 'Andragogie', 'INJEPS, Université d’Abomey-Calavi'],
            ['Chef de projets de développement', 'Développement local', 'Développement communautaire', 'INJEPS, Université d’Abomey-Calavi'],
            ['Spécialiste en développement local', 'Développement local', 'Développement communautaire', 'INJEPS, Université d’Abomey-Calavi'],
        ];

        foreach ($debouchesDuGuide as [$titre, $secteur, $filiere, $ecoles]) {
            $metiers[] = [
                'titre' => $titre,
                'description' => 'Débouché cité dans le Guide d’orientation 2026-2027 pour la filière « '.$filiere.' ».',
                'secteur' => $secteur,
                'ecoles' => $ecoles,
            ];
        }

        $existingTitles = array_fill_keys(
            array_map('mb_strtolower', $table->pluck('titre')->all()),
            true
        );

        $metiers = array_values(array_filter(
            $metiers,
            static fn (array $metier): bool => !isset($existingTitles[mb_strtolower($metier['titre'])])
        ));

        if ($metiers === []) {
            return;
        }

        $table->insert(array_map(static fn (array $metier): array => [
            ...$metier,
            'created_at' => $now,
            'updated_at' => $now,
        ], $metiers));
    }
}
