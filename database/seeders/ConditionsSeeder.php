<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Objet;
use App\Models\Condition;

class ConditionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Admin::find(1);
        
        if (!$admin) {
            $this->command->error('Admin avec ID 1 non trouvé');
            return;
        }

        $objets = Objet::where('admin_id', $admin->id)->get();

        if ($objets->isEmpty()) {
            $this->command->error('Aucun objet trouvé pour l\'admin ID 1');
            return;
        }

        // Conditions générales pour tous les objets
        $conditionsGenerales = [
            [
                'titre' => 'Pièce d\'identité requise',
                'description' => 'Une pièce d\'identité valide (carte d\'identité ou passeport) doit être présentée lors de la location',
                'ordre' => 1,
                'obligatoire' => true,
            ],
            [
                'titre' => 'Caution obligatoire',
                'description' => 'Le montant de la caution doit être versé avant la remise de l\'objet',
                'ordre' => 2,
                'obligatoire' => true,
            ],
            [
                'titre' => 'État de l\'objet',
                'description' => 'L\'objet doit être rendu dans le même état qu\'à la remise. Tout dommage sera facturé.',
                'ordre' => 3,
                'obligatoire' => true,
            ],
        ];

        // Conditions spécifiques par type d'objet
        $conditionsSpecifiques = [
            // Électronique
            'Télévision LED 55 pouces' => [
                [
                    'titre' => 'Installation professionnelle recommandée',
                    'description' => 'Pour les écrans de grande taille, nous recommandons une installation par un professionnel',
                    'ordre' => 4,
                    'obligatoire' => false,
                ],
            ],
            'Ordinateur portable MacBook Pro' => [
                [
                    'titre' => 'Sauvegarde des données',
                    'description' => 'L\'utilisateur est responsable de la sauvegarde de ses données. Aucune donnée ne sera récupérée en cas de problème.',
                    'ordre' => 4,
                    'obligatoire' => true,
                ],
                [
                    'titre' => 'Logiciels installés',
                    'description' => 'Aucun logiciel supplémentaire ne doit être installé sans autorisation',
                    'ordre' => 5,
                    'obligatoire' => true,
                ],
            ],
            // Mobilier
            'Table à manger extensible' => [
                [
                    'titre' => 'Transport et montage',
                    'description' => 'Le transport et le montage sont à la charge du locataire',
                    'ordre' => 4,
                    'obligatoire' => false,
                ],
                [
                    'titre' => 'Protection du sol',
                    'description' => 'Des protections doivent être installées sous les pieds pour éviter d\'abîmer le sol',
                    'ordre' => 5,
                    'obligatoire' => true,
                ],
            ],
            'Canapé 3 places' => [
                [
                    'titre' => 'Protection contre les taches',
                    'description' => 'Une housse de protection est fournie et doit être utilisée',
                    'ordre' => 4,
                    'obligatoire' => true,
                ],
            ],
            // Outillage
            'Perceuse visseuse sans fil' => [
                [
                    'titre' => 'Utilisation sécurisée',
                    'description' => 'L\'utilisateur doit avoir les compétences nécessaires pour utiliser cet outil en toute sécurité',
                    'ordre' => 4,
                    'obligatoire' => true,
                ],
                [
                    'titre' => 'Recharge de la batterie',
                    'description' => 'La batterie doit être rechargée avant le retour de l\'outil',
                    'ordre' => 5,
                    'obligatoire' => true,
                ],
            ],
            'Scie circulaire' => [
                [
                    'titre' => 'Équipement de protection',
                    'description' => 'Port de lunettes de protection et de gants obligatoire',
                    'ordre' => 4,
                    'obligatoire' => true,
                ],
                [
                    'titre' => 'Lame incluse',
                    'description' => 'La lame fournie doit être rendue avec l\'outil. Toute lame endommagée sera facturée.',
                    'ordre' => 5,
                    'obligatoire' => true,
                ],
            ],
            'Échelle télescopique 3,5m' => [
                [
                    'titre' => 'Utilisation sécurisée',
                    'description' => 'L\'échelle doit être utilisée sur un sol stable et plat. Ne pas dépasser la charge maximale indiquée.',
                    'ordre' => 4,
                    'obligatoire' => true,
                ],
            ],
            // Véhicules
            'Vélo électrique' => [
                [
                    'titre' => 'Casque obligatoire',
                    'description' => 'Le port du casque est obligatoire. Un casque peut être fourni sur demande.',
                    'ordre' => 4,
                    'obligatoire' => true,
                ],
                [
                    'titre' => 'Recharge de la batterie',
                    'description' => 'La batterie doit être rechargée avant le retour du vélo',
                    'ordre' => 5,
                    'obligatoire' => true,
                ],
                [
                    'titre' => 'Assurance responsabilité civile',
                    'description' => 'Une assurance responsabilité civile est recommandée',
                    'ordre' => 6,
                    'obligatoire' => false,
                ],
            ],
            'Trottinette électrique' => [
                [
                    'titre' => 'Casque obligatoire',
                    'description' => 'Le port du casque est obligatoire pour les utilisateurs de moins de 18 ans',
                    'ordre' => 4,
                    'obligatoire' => true,
                ],
                [
                    'titre' => 'Recharge de la batterie',
                    'description' => 'La batterie doit être rechargée avant le retour',
                    'ordre' => 5,
                    'obligatoire' => true,
                ],
            ],
            // Équipement sportif
            'Tapis de course' => [
                [
                    'titre' => 'Espace requis',
                    'description' => 'Un espace d\'au moins 2m x 1m est nécessaire pour l\'installation',
                    'ordre' => 4,
                    'obligatoire' => true,
                ],
                [
                    'titre' => 'Poids maximum',
                    'description' => 'Poids maximum utilisateur : 120 kg',
                    'ordre' => 5,
                    'obligatoire' => true,
                ],
            ],
            'Vélo de route' => [
                [
                    'titre' => 'Casque obligatoire',
                    'description' => 'Le port du casque est obligatoire',
                    'ordre' => 4,
                    'obligatoire' => true,
                ],
                [
                    'titre' => 'Taille du cadre',
                    'description' => 'Vérifier que la taille du cadre correspond à votre taille avant la location',
                    'ordre' => 5,
                    'obligatoire' => false,
                ],
            ],
            'Raquettes de tennis' => [
                [
                    'titre' => 'Cordage',
                    'description' => 'Le cordage est inclus. Toute casse de cordage due à une utilisation normale est acceptée.',
                    'ordre' => 4,
                    'obligatoire' => false,
                ],
            ],
            'Tente de camping 4 personnes' => [
                [
                    'titre' => 'Nettoyage obligatoire',
                    'description' => 'La tente doit être nettoyée et séchée avant le retour',
                    'ordre' => 4,
                    'obligatoire' => true,
                ],
                [
                    'titre' => 'Accessoires inclus',
                    'description' => 'Tous les accessoires fournis (piquets, mât, etc.) doivent être rendus',
                    'ordre' => 5,
                    'obligatoire' => true,
                ],
            ],
        ];

        $totalConditions = 0;

        foreach ($objets as $objet) {
            // Supprimer les conditions existantes pour éviter les doublons
            $objet->conditions()->delete();

            $ordre = 1;

            // Ajouter les conditions générales
            foreach ($conditionsGenerales as $conditionData) {
                Condition::create([
                    'objet_id' => $objet->id,
                    'titre' => $conditionData['titre'],
                    'description' => $conditionData['description'],
                    'ordre' => $ordre++,
                    'obligatoire' => $conditionData['obligatoire'],
                ]);
                $totalConditions++;
            }

            // Ajouter les conditions spécifiques si elles existent
            if (isset($conditionsSpecifiques[$objet->nom])) {
                foreach ($conditionsSpecifiques[$objet->nom] as $conditionData) {
                    Condition::create([
                        'objet_id' => $objet->id,
                        'titre' => $conditionData['titre'],
                        'description' => $conditionData['description'],
                        'ordre' => $conditionData['ordre'],
                        'obligatoire' => $conditionData['obligatoire'],
                    ]);
                    $totalConditions++;
                }
            }
        }

        $this->command->info("✅ {$totalConditions} conditions ajoutées pour " . $objets->count() . " objet(s) de l'admin ID {$admin->id}");
    }
}
