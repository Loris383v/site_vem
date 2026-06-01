<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\User;
use App\Models\Site;
use App\Models\Foreuse;
use App\Models\TypeCapteur;
use App\Models\Fabricant;
use App\Models\Capteur;
use App\Models\Releve;
use App\Models\Mesure;
use App\Models\TypeMateriel;
use App\Models\Materiel;
use App\Models\Fournisseur;
use App\Models\Commande;
use App\Models\Mouvement;
use App\Models\BonTransport;
use App\Models\TypeLog;
use App\Models\Log;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Nettoyage préalable pour éviter les doublons si lancé plusieurs fois
        DB::statement('SET CONSTRAINTS ALL DEFERRED;');

        // 1. Création des Rôles
        $roles = [
            'Administrateur', 'Direction', 'Chef de site', 'Technicien', 'Logistique', 'Chercheur', 'Opérateur'
        ];
        $roleModels = [];
        foreach ($roles as $role) {
            $roleModels[$role] = Role::create(['libelle' => $role]);
        }

        // 2. Création des Utilisateurs (Basé sur le vrai contexte VEM)
        $users = [
            User::create(['name' => 'Thomas Vidal', 'email' => 'admin@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Administrateur']->id]),
            User::create(['name' => 'Jean-Baptiste Maurin', 'email' => 'jb.maurin@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Direction']->id]),
            User::create(['name' => 'Lucien Perrier', 'email' => 'l.perrier@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Chef de site']->id]),
            User::create(['name' => 'Dr. Isabelle Morel', 'email' => 'i.morel@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Chercheur']->id]),
            User::create(['name' => 'Marc Delaunay', 'email' => 'm.delaunay@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Logistique']->id]),
            User::create(['name' => 'Operateur Alpha', 'email' => 'op1@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Opérateur']->id]),
            User::create(['name' => 'Operateur Beta', 'email' => 'op2@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Opérateur']->id]),
        ];

        // 3. Création des Sites
        $siteSiege = Site::create(['nom_site' => 'Siège Social', 'localisation' => 'Valence', 'quantite_minerai_en_stock' => '0']);
        $siteVercors = Site::create(['nom_site' => 'Site Pilote Vercors', 'localisation' => 'Massif du Vercors', 'quantite_minerai_en_stock' => '45.5']);
        $siteLabo = Site::create(['nom_site' => 'Laboratoire UGA', 'localisation' => 'Grenoble', 'quantite_minerai_en_stock' => '2.1']);

        // 4. Création des Foreuses
        $foreuse1 = Foreuse::create(['localisation' => 'Secteur Nord - Filon A', 'site_id' => $siteVercors->id]);
        $foreuse2 = Foreuse::create(['localisation' => 'Secteur Sud - Expérimental', 'site_id' => $siteVercors->id]);

        // 5. Référentiels Capteurs
        $typeTemp = TypeCapteur::create(['libelle' => 'Température']);
        $typeHum = TypeCapteur::create(['libelle' => 'Humidité']);
        $typeVib = TypeCapteur::create(['libelle' => 'Vibrations']);
        $typeProf = TypeCapteur::create(['libelle' => 'Profondeur']);

        $fab1 = Fabricant::create(['nom_fabricant' => 'SensorTech Ind.']);
        $fab2 = Fabricant::create(['nom_fabricant' => 'DrillEquip']);

        // 6. Création des Capteurs (Clés primaires String)
        $capteurs = [
            Capteur::create(['id' => 'CAPT-T-001', 'modele' => 'ThermoPro V2', 'localisation' => 'Tête de forage', 'unite_mesure' => '°C', 'date_mise_service' => '2024-06-15', 'seuil_min' => -10, 'seuil_max' => 85, 'fabricant_id' => $fab1->id, 'type_capteur_id' => $typeTemp->id, 'foreuse_id' => $foreuse1->id]),
            Capteur::create(['id' => 'CAPT-V-001', 'modele' => 'VibraSense X', 'localisation' => 'Arbre moteur', 'unite_mesure' => 'Hz', 'date_mise_service' => '2024-06-15', 'seuil_min' => 0, 'seuil_max' => 150, 'fabricant_id' => $fab2->id, 'type_capteur_id' => $typeVib->id, 'foreuse_id' => $foreuse1->id]),
            Capteur::create(['id' => 'CAPT-H-002', 'modele' => 'HumiTrack', 'localisation' => 'Paroi rocheuse', 'unite_mesure' => '%', 'date_mise_service' => '2025-01-10', 'seuil_min' => 0, 'seuil_max' => 100, 'fabricant_id' => $fab1->id, 'type_capteur_id' => $typeHum->id, 'foreuse_id' => $foreuse2->id]),
        ];

        // 7. Génération de plein de Relevés et Mesures
        $operateurs = [$users[5], $users[6]];
        for ($i = 1; $i <= 25; $i++) {
            // On s'assure que chaque jour est différent en utilisant $i
            $dateReleve = Carbon::now()->subDays($i * 2);
            $isAnomalie = rand(1, 10) > 8; // 20% de chance d'avoir une anomalie

            $releve = Releve::create([
                'date_releve' => $dateReleve->format('Y-m-d'),
                'profondeur' => rand(1000, 5000) / 100,
                'observations' => 'Forage de routine. Roche de type sédimentaire.',
                'anomalies' => $isAnomalie ? 'Légère surchauffe détectée sur la tête de forage.' : null,
                'foreuse_id' => rand(0, 1) == 0 ? $foreuse1->id : $foreuse2->id,
                'user_id' => $operateurs[array_rand($operateurs)]->id,
            ]);

            // Générer des mesures par relevé avec un temps garanti unique
            foreach ($capteurs as $indexCapteur => $capteur) {
                if (rand(0, 1) == 1) {
                    Mesure::create([
                        'capteur_id' => $capteur->id,
                        // Ajout de $i et $indexCapteur dans les minutes/secondes pour une unicité absolue
                        'horodatage' => $dateReleve->copy()->addHours(rand(8, 16))->addMinutes($i)->addSeconds($indexCapteur * 15)->format('Y-m-d H:i:s'),
                        'valeur' => rand(2000, 8000) / 100,
                        'releve_id' => $releve->id,
                    ]);
                }
            }
        }

        // 8. Logistique : Référentiels
        $typeOutil = TypeMateriel::create(['libelle' => 'Outils de forage']);
        $typeEPI = TypeMateriel::create(['libelle' => 'Équipement Protection']);

        $fournisseur = Fournisseur::create([
            'nom_fournisseur' => 'Rhône-Alpes Matériaux',
            'adresse' => 'Z.I. des Auréats',
            'ville' => 'Valence',
            'code_postal' => '26000',
            'telephone' => '04 75 00 00 00',
            'email' => 'contact@ram-materiaux.fr'
        ]);

        // 9. Inventaire Matériel
        $materiels = [
            Materiel::create(['reference' => 'OUT-F-01', 'libelle' => 'Tête de forage diamant', 'quantite' => 3, 'type_materiel_id' => $typeOutil->id]),
            Materiel::create(['reference' => 'OUT-F-02', 'libelle' => 'Tige d\'extension 2m', 'quantite' => 12, 'type_materiel_id' => $typeOutil->id]),
            Materiel::create(['reference' => 'EPI-C-01', 'libelle' => 'Casque de chantier renforcé', 'quantite' => 4, 'type_materiel_id' => $typeEPI->id]),
        ];

        // 10. Quelques commandes
        Commande::create([
            'date_commande' => Carbon::now()->subDays(5)->format('Y-m-d'),
            'materiel_reference' => 'EPI-C-01',
            'fournisseur_id' => $fournisseur->id,
            'user_id' => $users[4]->id, // Marc Delaunay (Logistique)
        ]);

        // 11. Mouvements de Minerai (Vercorium) et Bons de Transport
        for ($i = 1; $i <= 15; $i++) {
            $isEntree = rand(0, 1) == 1;
            $mouvement = Mouvement::create([
                'date_mouvement' => Carbon::now()->subDays(rand(1, 30))->format('Y-m-d'),
                'type_entree_sortie' => $isEntree ? 'Entrée' : 'Sortie',
                'quantite_minerai_concernee' => rand(10, 500) . ' kg',
                'user_id' => $users[4]->id, // Logistique
                'site_id' => $siteVercors->id,
            ]);

            // Si c'est une sortie du Vercors, on génère un bon de transport vers Valence ou Grenoble
            if (!$isEntree) {
                BonTransport::create([
                    'id' => 'BT-' . Carbon::now()->year . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'date_depart' => Carbon::parse($mouvement->date_mouvement)->addHours(8)->format('Y-m-d H:i:s'),
                    'destination' => rand(0, 1) == 0 ? 'Siège Valence' : 'Laboratoire UGA Grenoble',
                    'mouvement_id' => $mouvement->id,
                ]);
            }
        }

        // 12. Type de Logs
        TypeLog::create(['libelle' => 'Connexion']);
        TypeLog::create(['libelle' => 'Modification de données']);
    }
}
