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
        DB::statement('TRUNCATE TABLE logs, mesures, bon_transports, mouvements, commandes, materiels, releves, capteurs, foreuses, sites, fabricants, type_capteurs, type_materiels, type_logs, fournisseurs RESTART IDENTITY CASCADE;');

        // 1. Création des Rôles
        $roles = [
            'Administrateur', 'Direction', 'Chef de site', 'Technicien', 'Logistique', 'Chercheur', 'Opérateur'
        ];
        $roleModels = [];
        foreach ($roles as $role) {
            $roleModels[$role] = Role::firstOrCreate(['libelle' => $role]);
        }

        // 2. Création des Utilisateurs (Basé sur le vrai contexte VEM)
        $userData = [
            ['name' => 'Thomas Vidal', 'email' => 'admin@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Administrateur']->id],
            ['name' => 'Jean-Baptiste Maurin', 'email' => 'jb.maurin@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Direction']->id],
            ['name' => 'Lucien Perrier', 'email' => 'l.perrier@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Chef de site']->id],
            ['name' => 'Dr. Isabelle Morel', 'email' => 'i.morel@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Chercheur']->id],
            ['name' => 'Marc Delaunay', 'email' => 'm.delaunay@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Logistique']->id],
            ['name' => 'Operateur Alpha', 'email' => 'op1@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Opérateur']->id],
            ['name' => 'Operateur Beta', 'email' => 'op2@vem.fr', 'password' => Hash::make('password123'), 'role_id' => $roleModels['Opérateur']->id],
        ];
        
        $users = [];
        foreach ($userData as $data) {
            $users[] = User::firstOrCreate(['email' => $data['email']], $data);
        }

        // Dictionnaire pour référencer facilement les utilisateurs par email
        $userMap = [];
        foreach ($users as $u) {
            $userMap[$u->email] = $u;
        }
        $operators = [$userMap['op1@vem.fr'], $userMap['op2@vem.fr']];

        // 3. Création des Sites (Riche & Coordonné)
        $sitesData = [
            ['nom_site' => 'Siège Social', 'localisation' => 'Valence', 'quantite_minerai_en_stock' => '0'],
            ['nom_site' => 'Site Pilote Vercors', 'localisation' => 'Massif du Vercors', 'quantite_minerai_en_stock' => '0'],
            ['nom_site' => 'Laboratoire UGA', 'localisation' => 'Grenoble', 'quantite_minerai_en_stock' => '0'],
            ['nom_site' => 'Mine de la Tarentaise', 'localisation' => 'Savoie', 'quantite_minerai_en_stock' => '0'],
            ['nom_site' => 'Carrière du Queyras', 'localisation' => 'Hautes-Alpes', 'quantite_minerai_en_stock' => '0'],
            ['nom_site' => 'Site d\'Extraction Oisans', 'localisation' => 'Isère', 'quantite_minerai_en_stock' => '0'],
            ['nom_site' => 'Centre de Stockage Lyon', 'localisation' => 'Lyon', 'quantite_minerai_en_stock' => '0'],
            ['nom_site' => 'Site de Forage Mont-Blanc', 'localisation' => 'Chamonix', 'quantite_minerai_en_stock' => '0'],
            ['nom_site' => 'Mine d\'Orcières', 'localisation' => 'Hautes-Alpes', 'quantite_minerai_en_stock' => '0'],
        ];
        
        $siteModels = [];
        foreach ($sitesData as $data) {
            $siteModels[$data['nom_site']] = Site::create($data);
        }

        // 4. Création des Foreuses (Multiples sites d'extraction)
        $foreusesData = [
            ['localisation' => 'Secteur Nord - Filon A', 'site_id' => $siteModels['Site Pilote Vercors']->id],
            ['localisation' => 'Secteur Sud - Expérimental', 'site_id' => $siteModels['Site Pilote Vercors']->id],
            ['localisation' => 'Galerie Ouest - Filon Noir', 'site_id' => $siteModels['Mine de la Tarentaise']->id],
            ['localisation' => 'Galerie Est - Filon Argent', 'site_id' => $siteModels['Mine de la Tarentaise']->id],
            ['localisation' => 'Zone Haute - Filon Bleu', 'site_id' => $siteModels['Carrière du Queyras']->id],
            ['localisation' => 'Puits Central - Filon Principal', 'site_id' => $siteModels['Site d\'Extraction Oisans']->id],
            ['localisation' => 'Galerie Sud - Profondeur A', 'site_id' => $siteModels['Site d\'Extraction Oisans']->id],
            ['localisation' => 'Galerie Nord - Profondeur B', 'site_id' => $siteModels['Site d\'Extraction Oisans']->id],
            ['localisation' => 'Secteur Glacier Blanc', 'site_id' => $siteModels['Site de Forage Mont-Blanc']->id],
            ['localisation' => 'Secteur Sommet - Filon Blanc', 'site_id' => $siteModels['Mine d\'Orcières']->id],
        ];

        $foreuseModels = [];
        foreach ($foreusesData as $data) {
            $foreuseModels[] = Foreuse::create($data);
        }

        // 5. Référentiels Capteurs
        $typeTemp = TypeCapteur::create(['libelle' => 'Température']);
        $typeHum = TypeCapteur::create(['libelle' => 'Humidité']);
        $typeVib = TypeCapteur::create(['libelle' => 'Vibrations']);
        $typeProf = TypeCapteur::create(['libelle' => 'Profondeur']);
        $typePres = TypeCapteur::create(['libelle' => 'Pression']);
        $typeGas = TypeCapteur::create(['libelle' => 'Gaz CO2']);

        $fab1 = Fabricant::create(['nom_fabricant' => 'SensorTech Ind.']);
        $fab2 = Fabricant::create(['nom_fabricant' => 'DrillEquip']);
        $fab3 = Fabricant::create(['nom_fabricant' => 'Precision Instruments']);
        $fab4 = Fabricant::create(['nom_fabricant' => 'GeoMeasure SAS']);
        $fab5 = Fabricant::create(['nom_fabricant' => 'Titan Sensors Inc']);
        
        $fabricants = [$fab1, $fab2, $fab3, $fab4, $fab5];

        // 6. Création des Capteurs (4 par foreuse)
        $capteurs = [];
        $typesAndProps = [
            ['type' => $typeTemp, 'unite' => '°C', 'prefix' => 'T', 'min' => -10, 'max' => 85, 'model' => 'ThermoPro V2'],
            ['type' => $typeVib, 'unite' => 'Hz', 'prefix' => 'V', 'min' => 0, 'max' => 150, 'model' => 'VibraSense X'],
            ['type' => $typeHum, 'unite' => '%', 'prefix' => 'H', 'min' => 0, 'max' => 100, 'model' => 'HumiTrack'],
            ['type' => $typeProf, 'unite' => 'm', 'prefix' => 'D', 'min' => 0, 'max' => 200, 'model' => 'DepthGauge Pro'],
            ['type' => $typePres, 'unite' => 'bar', 'prefix' => 'P', 'min' => 0, 'max' => 300, 'model' => 'PresMax 300'],
            ['type' => $typeGas, 'unite' => 'ppm', 'prefix' => 'G', 'min' => 0, 'max' => 1000, 'model' => 'EcoGuard Gas'],
        ];

        foreach ($foreuseModels as $foreuse) {
            // Mélanger et sélectionner 4 types de capteurs pour cette foreuse
            $selectedIndices = array_rand($typesAndProps, 4);
            foreach ($selectedIndices as $typeIdx) {
                $prop = $typesAndProps[$typeIdx];
                $fabricant = $fabricants[array_rand($fabricants)];
                
                $id = 'CAPT-' . $prop['prefix'] . '-' . str_pad($foreuse->id, 3, '0', STR_PAD_LEFT);
                $cnt = 1;
                $originalId = $id;
                while (Capteur::where('id', $id)->exists()) {
                    $id = $originalId . '-' . $cnt;
                    $cnt++;
                }

                $capteurs[] = Capteur::create([
                    'id' => $id,
                    'modele' => $prop['model'],
                    'localisation' => 'Tête de forage - ' . $prop['type']->libelle,
                    'unite_mesure' => $prop['unite'],
                    'date_mise_service' => Carbon::now()->subMonths(rand(3, 12))->format('Y-m-d'),
                    'seuil_min' => $prop['min'],
                    'seuil_max' => $prop['max'],
                    'fabricant_id' => $fabricant->id,
                    'type_capteur_id' => $prop['type']->id,
                    'foreuse_id' => $foreuse->id
                ]);
            }
        }

        // 7. Génération de Relevés et de Mesures COHÉRENTS
        foreach ($foreuseModels as $foreuse) {
            // Filtrer les capteurs de cette foreuse
            $foreuseCapteurs = array_filter($capteurs, function($c) use ($foreuse) {
                return $c->foreuse_id === $foreuse->id;
            });
            
            // Générer des relevés sur les 30 derniers jours (tous les 2 à 3 jours)
            for ($day = 30; $day >= 1; $day -= rand(2, 3)) {
                $dateReleve = Carbon::now()->subDays($day);
                
                // 15% de chance d'avoir une anomalie
                $hasAnomaly = rand(1, 100) <= 15;
                $anomaliesList = [
                    'Surchauffe sur la tête de forage.',
                    'Vibrations excessives détectées.',
                    'Humidité anormale de la paroi rocheuse.',
                    'Pression hydraulique en baisse.',
                    'Taux de CO2 légèrement élevé dans la galerie.',
                ];
                $anomaly = $hasAnomaly ? $anomaliesList[array_rand($anomaliesList)] : null;
                
                // Profondeur cohérente (augmente à chaque relevé successif)
                $baseDepth = 50 + (30 - $day) * 4 + rand(-2, 2);
                
                $releve = Releve::create([
                    'date_releve' => $dateReleve->format('Y-m-d'),
                    'profondeur' => max(10.0, $baseDepth),
                    'observations' => $anomaly ? 'Problème technique signalé.' : 'Forage stable. Tout fonctionne normalement.',
                    'anomalies' => $anomaly,
                    'foreuse_id' => $foreuse->id,
                    'user_id' => $operators[array_rand($operators)]->id,
                ]);

                // Générer des mesures pour les capteurs
                foreach ($foreuseCapteurs as $indexCapteur => $capteur) {
                    if (rand(1, 100) <= 85) { // 85% de chance d'avoir une mesure active
                        $seuilMin = $capteur->seuil_min ?? 0;
                        $seuilMax = $capteur->seuil_max ?? 100;
                        
                        $valeur = 0.0;
                        $isCorrelatedAnomaly = false;
                        
                        if ($anomaly) {
                            if (str_contains($anomaly, 'Surchauffe') && $capteur->type_capteur_id == $typeTemp->id) {
                                $valeur = $seuilMax + rand(5, 25);
                                $isCorrelatedAnomaly = true;
                            } elseif (str_contains($anomaly, 'Vibrations') && $capteur->type_capteur_id == $typeVib->id) {
                                $valeur = $seuilMax + rand(10, 50);
                                $isCorrelatedAnomaly = true;
                            } elseif (str_contains($anomaly, 'Humidité') && $capteur->type_capteur_id == $typeHum->id) {
                                $valeur = $seuilMax + rand(5, 15);
                                $isCorrelatedAnomaly = true;
                            } elseif (str_contains($anomaly, 'Pression') && $capteur->type_capteur_id == $typePres->id) {
                                $valeur = $seuilMin - rand(5, 20);
                                $isCorrelatedAnomaly = true;
                            } elseif (str_contains($anomaly, 'CO2') && $capteur->type_capteur_id == $typeGas->id) {
                                $valeur = $seuilMax + rand(50, 200);
                                $isCorrelatedAnomaly = true;
                            }
                        }
                        
                        if (!$isCorrelatedAnomaly) {
                            // Valeur standard sécurisée à l'intérieur des limites de seuil
                            $margin = ($seuilMax - $seuilMin) * 0.1;
                            $valeur = rand(($seuilMin + $margin) * 100, ($seuilMax - $margin) * 100) / 100;
                        }

                        $horodatage = $dateReleve->copy()
                            ->addHours(rand(8, 17))
                            ->addMinutes(rand(0, 59))
                            ->addSeconds($indexCapteur)
                            ->format('Y-m-d H:i:s');

                        Mesure::create([
                            'capteur_id' => $capteur->id,
                            'horodatage' => $horodatage,
                            'valeur' => $valeur,
                            'releve_id' => $releve->id,
                        ]);
                    }
                }
            }
        }

        // 8. Logistique : Référentiels Matériels et Fournisseurs
        $typeOutil = TypeMateriel::create(['libelle' => 'Outils de forage']);
        $typeEPI = TypeMateriel::create(['libelle' => 'Équipement Protection']);
        $typeConso = TypeMateriel::create(['libelle' => 'Consommables']);
        $typeElec = TypeMateriel::create(['libelle' => 'Électronique']);

        $fournisseur1 = Fournisseur::create([
            'nom_fournisseur' => 'Rhône-Alpes Matériaux',
            'adresse' => 'Z.I. des Auréats',
            'ville' => 'Valence',
            'code_postal' => '26000',
            'telephone' => '04 75 00 00 00',
            'email' => 'contact@ram-materiaux.fr'
        ]);

        $fournisseur2 = Fournisseur::create([
            'nom_fournisseur' => 'Foreuses de l\'Ouest',
            'adresse' => '45 Rue de la Métallurgie',
            'ville' => 'Nantes',
            'code_postal' => '44000',
            'telephone' => '02 40 11 22 33',
            'email' => 'commercial@foreuses-ouest.fr'
        ]);

        $fournisseur3 = Fournisseur::create([
            'nom_fournisseur' => 'GeoOutils SARL',
            'adresse' => 'Avenue des Mines',
            'ville' => 'Toulouse',
            'code_postal' => '31000',
            'telephone' => '05 61 44 55 66',
            'email' => 'info@geooutils.fr'
        ]);

        $fournisseur4 = Fournisseur::create([
            'nom_fournisseur' => 'SecuriteMax SAS',
            'adresse' => '12 Rue de la Protection',
            'ville' => 'Lyon',
            'code_postal' => '69007',
            'telephone' => '04 72 88 99 00',
            'email' => 'commandes@securitemax.fr'
        ]);

        $fournisseursList = [$fournisseur1, $fournisseur2, $fournisseur3, $fournisseur4];

        // 9. Inventaire Matériel
        $materielsData = [
            ['reference' => 'OUT-F-01', 'libelle' => 'Tête de forage diamant', 'quantite' => 5, 'type_materiel_id' => $typeOutil->id],
            ['reference' => 'OUT-F-02', 'libelle' => 'Tige d\'extension 2m', 'quantite' => 24, 'type_materiel_id' => $typeOutil->id],
            ['reference' => 'OUT-F-03', 'libelle' => 'Trépan à cônes rotatifs', 'quantite' => 3, 'type_materiel_id' => $typeOutil->id],
            
            ['reference' => 'EPI-C-01', 'libelle' => 'Casque de chantier renforcé', 'quantite' => 15, 'type_materiel_id' => $typeEPI->id],
            ['reference' => 'EPI-G-02', 'libelle' => 'Gants anti-coupure Kevlar', 'quantite' => 30, 'type_materiel_id' => $typeEPI->id],
            ['reference' => 'EPI-L-03', 'libelle' => 'Lunettes de protection UV', 'quantite' => 20, 'type_materiel_id' => $typeEPI->id],
            
            ['reference' => 'CON-F-01', 'libelle' => 'Fluide de refroidissement 20L', 'quantite' => 50, 'type_materiel_id' => $typeConso->id],
            ['reference' => 'CON-G-02', 'libelle' => 'Graisse haute température 5kg', 'quantite' => 15, 'type_materiel_id' => $typeConso->id],
            
            ['reference' => 'ELC-M-01', 'libelle' => 'Module transmission radio', 'quantite' => 8, 'type_materiel_id' => $typeElec->id],
            ['reference' => 'ELC-C-02', 'libelle' => 'Câble blindé capteur 10m', 'quantite' => 12, 'type_materiel_id' => $typeElec->id],
        ];

        $materielModels = [];
        foreach ($materielsData as $data) {
            $materielModels[] = Materiel::create($data);
        }

        // 10. Commandes
        for ($i = 1; $i <= 25; $i++) {
            $mat = $materielModels[array_rand($materielModels)];
            $fournisseur = $fournisseursList[array_rand($fournisseursList)];
            
            Commande::create([
                'date_commande' => Carbon::now()->subDays(rand(2, 60))->format('Y-m-d'),
                'materiel_reference' => $mat->reference,
                'fournisseur_id' => $fournisseur->id,
                'user_id' => $userMap['m.delaunay@vem.fr']->id, // Marc Delaunay (Logistique)
            ]);
        }

        // 11. Mouvements de Minerai (Vercorium) et Bons de Transport (Double entrée + Simulation stocks cohérents)
        $miningSites = [
            $siteModels['Site Pilote Vercors'],
            $siteModels['Mine de la Tarentaise'],
            $siteModels['Carrière du Queyras'],
            $siteModels['Site d\'Extraction Oisans'],
            $siteModels['Mine d\'Orcières'],
        ];

        $receivingSites = [
            $siteModels['Siège Social'],
            $siteModels['Laboratoire UGA'],
            $siteModels['Centre de Stockage Lyon'],
        ];

        // Stock initial de chaque site à 0
        $stockValues = [];
        foreach ($siteModels as $site) {
            $stockValues[$site->id] = 0.0;
        }

        // Générer une série chronologique
        $events = [];
        for ($i = 0; $i < 60; $i++) {
            $events[] = [
                'date' => Carbon::now()->subDays(rand(1, 45))->addHours(rand(1, 23))->addMinutes(rand(0, 59)),
            ];
        }

        // Trier chronologiquement
        usort($events, function($a, $b) {
            return $a['date']->timestamp <=> $b['date']->timestamp;
        });

        $bonTransportCount = 1;
        
        foreach ($events as $event) {
            $date = $event['date'];
            
            // 60% chance de transfert d'un site à un autre, 40% chance d'extraction (production pure)
            $isTransfert = (rand(1, 100) > 40);
            
            if (!$isTransfert) {
                // Extraction pure sur un site minier
                $site = $miningSites[array_rand($miningSites)];
                $qty = rand(50, 400);
                
                Mouvement::create([
                    'date_mouvement' => $date->format('Y-m-d'),
                    'type_entree_sortie' => 'Entrée',
                    'quantite_minerai_concernee' => $qty . ' kg',
                    'user_id' => $userMap['m.delaunay@vem.fr']->id,
                    'site_id' => $site->id,
                ]);
                $stockValues[$site->id] += $qty;
            } else {
                // Transfert : Sortie d'un site minier vers un site de stockage/labo
                // Trouver les sites avec du stock disponible
                $availableSites = array_filter($miningSites, function($s) use ($stockValues) {
                    return $stockValues[$s->id] >= 30.0;
                });
                
                if (empty($availableSites)) {
                    // Fallback à de l'extraction pure
                    $site = $miningSites[array_rand($miningSites)];
                    $qty = rand(50, 400);
                    Mouvement::create([
                        'date_mouvement' => $date->format('Y-m-d'),
                        'type_entree_sortie' => 'Entrée',
                        'quantite_minerai_concernee' => $qty . ' kg',
                        'user_id' => $userMap['m.delaunay@vem.fr']->id,
                        'site_id' => $site->id,
                    ]);
                    $stockValues[$site->id] += $qty;
                } else {
                    $sourceSite = $availableSites[array_rand($availableSites)];
                    $maxQty = min(500.0, $stockValues[$sourceSite->id]);
                    $qty = rand(30, (int)$maxQty);
                    
                    // Créer la sortie du site de production
                    $mouvementSortie = Mouvement::create([
                        'date_mouvement' => $date->format('Y-m-d'),
                        'type_entree_sortie' => 'Sortie',
                        'quantite_minerai_concernee' => $qty . ' kg',
                        'user_id' => $userMap['m.delaunay@vem.fr']->id,
                        'site_id' => $sourceSite->id,
                    ]);
                    $stockValues[$sourceSite->id] -= $qty;
                    
                    // Choix du site récepteur
                    $destSite = $receivingSites[array_rand($receivingSites)];
                    
                    // Bon de transport
                    BonTransport::create([
                        'id' => 'BT-' . $date->year . '-' . str_pad($bonTransportCount++, 4, '0', STR_PAD_LEFT),
                        'date_depart' => $date->copy()->addMinutes(30)->format('Y-m-d H:i:s'),
                        'destination' => $destSite->nom_site . ' (' . $destSite->localisation . ')',
                        'mouvement_id' => $mouvementSortie->id,
                    ]);
                    
                    // Arrivée au site récepteur (quelques heures plus tard)
                    $dateArrivee = $date->copy()->addHours(rand(2, 24));
                    Mouvement::create([
                        'date_mouvement' => $dateArrivee->format('Y-m-d'),
                        'type_entree_sortie' => 'Entrée',
                        'quantite_minerai_concernee' => $qty . ' kg',
                        'user_id' => $userMap['m.delaunay@vem.fr']->id,
                        'site_id' => $destSite->id,
                    ]);
                    $stockValues[$destSite->id] += $qty;
                }
            }
        }

        // Mettre à jour la colonne de stock physique finale sur chaque site
        foreach ($stockValues as $siteId => $finalStock) {
            $site = Site::find($siteId);
            $site->quantite_minerai_en_stock = (string)round($finalStock, 1);
            $site->save();
        }

        // 12. Type de Logs et Logs système cohérents
        $typeConnexion = TypeLog::create(['libelle' => 'Connexion']);
        $typeModif = TypeLog::create(['libelle' => 'Modification de données']);
        $typeAlerte = TypeLog::create(['libelle' => 'Alerte Capteur']);
        $typeMaint = TypeLog::create(['libelle' => 'Maintenance']);

        // Générer 60 logs système cohérents
        for ($i = 0; $i < 60; $i++) {
            $logDate = Carbon::now()->subDays(rand(0, 45))->addHours(rand(0, 23))->addMinutes(rand(0, 59));
            $randomUser = $users[array_rand($users)];
            
            $typeRoll = rand(1, 100);
            
            if ($typeRoll <= 40) {
                // Connexion
                $l = Log::create([
                    'contenu' => 'Connexion réussie de l\'utilisateur ' . $randomUser->name . ' depuis l\'IP 192.168.1.' . rand(10, 254),
                    'user_id' => $randomUser->id,
                    'type_log_id' => $typeConnexion->id,
                ]);
            } elseif ($typeRoll <= 70) {
                // Modification de données
                $actions = [
                    'Mise à jour de l\'inventaire matériel (Référence OUT-F-02).',
                    'Création d\'un relevé de forage pour la foreuse ' . rand(1, 10) . '.',
                    'Modification des seuils d\'alerte pour le capteur CAPT-T-001.',
                    'Ajout d\'une nouvelle commande fournisseur.',
                ];
                $l = Log::create([
                    'contenu' => $actions[array_rand($actions)],
                    'user_id' => $randomUser->id,
                    'type_log_id' => $typeModif->id,
                ]);
            } elseif ($typeRoll <= 90) {
                // Alerte Capteur
                $alertCapteurs = ['CAPT-T-001', 'CAPT-V-001', 'CAPT-H-002', 'CAPT-P-003'];
                $capteurId = $alertCapteurs[array_rand($alertCapteurs)];
                $l = Log::create([
                    'contenu' => 'ALERTE : Dépassement de seuil critique détecté par le capteur ' . $capteurId,
                    'user_id' => $randomUser->id,
                    'type_log_id' => $typeAlerte->id,
                ]);
            } else {
                // Maintenance
                $maintTexts = [
                    'Maintenance préventive effectuée sur la foreuse ' . rand(1, 10) . '.',
                    'Remplacement du trépan sur la foreuse ' . rand(1, 10) . '.',
                    'Calibrage du capteur CAPT-T-001.',
                ];
                $l = Log::create([
                    'contenu' => $maintTexts[array_rand($maintTexts)],
                    'user_id' => $randomUser->id,
                    'type_log_id' => $typeMaint->id,
                ]);
            }
            
            $l->created_at = $logDate;
            $l->updated_at = $logDate;
            $l->save();
        }
    }
}
