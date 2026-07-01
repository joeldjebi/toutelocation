<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class OpenAIVisionService
{
    private $apiKey;
    private $apiUrl = 'https://api.openai.com/v1/chat/completions';
    private $model = 'gpt-4o';

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');
    }

    /**
     * Analyse une image et extrait des descriptions d'objets pour la recherche
     *
     * @param string $imagePath Chemin vers l'image à analyser
     * @return array Tableau contenant les labels et descriptions extraits
     */
    public function analyzeImage(string $imagePath): array
    {
        if (empty($this->apiKey)) {
            Log::error('❌ OpenAI API key non configurée');
            throw new \Exception('OpenAI API key non configurée. Veuillez ajouter OPENAI_API_KEY dans votre fichier .env');
        }

        try {
            // Lire et encoder l'image en base64
            $imageContent = file_get_contents($imagePath);
            $base64Image = base64_encode($imageContent);
            $mimeType = mime_content_type($imagePath) ?: 'image/jpeg';

            Log::info('🔍 Début de l\'analyse d\'image avec OpenAI Vision', [
                'image_path' => $imagePath,
                'image_size' => filesize($imagePath) . ' bytes',
                'mime_type' => $mimeType
            ]);

            // Construire le prompt adapté à la recherche d'objets
            $prompt = $this->getSearchPrompt();

            // Construire le payload pour OpenAI
            $payload = [
                'model' => $this->model,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => $prompt,
                            ],
                            [
                                'type' => 'image_url',
                                'image_url' => [
                                    'url' => "data:{$mimeType};base64,{$base64Image}",
                                    'detail' => 'high',
                                ]
                            ]
                        ]
                    ]
                ],
                'max_tokens' => 2000
            ];

            Log::info('📤 Envoi de la requête à OpenAI Vision API', [
                'url' => $this->apiUrl,
                'model' => $this->model,
                'image_size' => strlen($base64Image) . ' bytes (base64)'
            ]);

            // Faire l'appel API
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $this->apiKey,
            ])->timeout(30)->post($this->apiUrl, $payload);

            // Logger la réponse
            Log::info('📥 Réponse OpenAI Vision API', [
                'status_code' => $response->status(),
                'response_size' => strlen($response->body()) . ' bytes'
            ]);

            if (!$response->successful()) {
                $errorBody = $response->json();
                Log::error('❌ Erreur OpenAI Vision API', [
                    'status' => $response->status(),
                    'error' => $errorBody
                ]);
                throw new \Exception('Erreur lors de l\'analyse d\'image: ' . ($errorBody['error']['message'] ?? 'Erreur inconnue'));
            }

            $responseData = $response->json();
            $content = $responseData['choices'][0]['message']['content'] ?? '';

            Log::info('✅ Réponse OpenAI reçue', [
                'content_length' => strlen($content),
                'content_preview' => substr($content, 0, 200) . '...'
            ]);

            // Nettoyer et parser la réponse JSON
            $cleanedResponse = $this->cleanJsonResponse($content);
            $jsonData = json_decode($cleanedResponse, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('❌ Erreur de parsing JSON', [
                    'json_error' => json_last_error_msg(),
                    'raw_content' => substr($content, 0, 500)
                ]);
                throw new \Exception('Impossible de parser la réponse JSON de OpenAI');
            }

            // Combiner les labels principaux et secondaires pour la compatibilité
            $labelsPrincipaux = $jsonData['labelsPrincipaux'] ?? [];
            $labelsSecondaires = $jsonData['labelsSecondaires'] ?? [];
            $allLabels = array_merge($labelsPrincipaux, $labelsSecondaires);
            
            // Si l'ancien format est utilisé (labels), l'utiliser comme fallback
            if (empty($allLabels) && isset($jsonData['labels'])) {
                $allLabels = $jsonData['labels'];
                $labelsPrincipaux = array_slice($jsonData['labels'], 0, 5); // Prendre les 5 premiers comme principaux
            }

            Log::info('📊 Données extraites de l\'image', [
                'labels_principaux' => $labelsPrincipaux,
                'labels_secondaires' => $labelsSecondaires,
                'labels_tous' => $allLabels,
                'description' => $jsonData['description'] ?? '',
                'categorie_suggeree' => $jsonData['categorieSuggeree'] ?? ''
            ]);

            return [
                'labels' => $allLabels, // Pour compatibilité
                'labels_principaux' => $labelsPrincipaux,
                'labels_secondaires' => $labelsSecondaires,
                'description' => $jsonData['description'] ?? '',
                'categorie_suggeree' => $jsonData['categorieSuggeree'] ?? '',
                'raw_response' => $jsonData
            ];

        } catch (\Exception $e) {
            Log::error('❌ Erreur lors de l\'analyse d\'image', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Nettoie la réponse JSON en retirant les markdown et autres caractères
     */
    private function cleanJsonResponse(string $content): string
    {
        // Retirer les blocs de code markdown
        $cleaned = preg_replace('/```json\s*/', '', $content);
        $cleaned = preg_replace('/```\s*/', '', $cleaned);
        
        // Retirer les espaces et retours à la ligne en début/fin
        $cleaned = trim($cleaned);
        
        return $cleaned;
    }

    /**
     * Retourne le prompt adapté à la recherche d'objets
     */
    private function getSearchPrompt(): string
    {
        return <<<'PROMPT'
Vous êtes un système d'analyse intelligent chargé d'analyser des images d'objets pour une plateforme de location d'objets.

## Votre mission

Analysez l'image fournie et extrayez des informations PRÉCISES et PERTINENTES pour rechercher des objets similaires dans une base de données de location.

## Informations à extraire

### 1. Labels principaux (OBLIGATOIRE - 3 à 5 labels les plus importants)
Identifiez l'objet PRINCIPAL visible dans l'image. Extrayez 3 à 5 mots-clés ESSENTIELS qui décrivent précisément cet objet :
- Le nom exact de l'objet (ex: "table", "télévision", "ordinateur", "voiture", "vélo", "chaise")
- Prioriser les noms d'objets concrets plutôt que des adjectifs
- Éviter les termes trop génériques comme "objet", "chose", "article"
- Si plusieurs objets sont visibles, identifier l'objet PRINCIPAL ou le plus visible

### 2. Labels secondaires (optionnel - 3 à 5 labels supplémentaires)
Caractéristiques visuelles, matériaux, style, marques, etc. qui peuvent aider à affiner la recherche :
- Matériaux (ex: "bois", "métal", "plastique")
- Couleurs si pertinentes (ex: "rouge", "noir", "blanc")
- Style/design (ex: "moderne", "vintage", "design")
- Marques si clairement visibles (ex: "Samsung", "Apple", "IKEA")
- Type/usage (ex: "portable", "fixe", "extensible")

### 3. Description précise
Fournissez une description courte et PRÉCISE de l'objet principal (maximum 80 mots). 
- Décrire l'objet principal, pas l'environnement
- Mentionner les caractéristiques distinctives
- Utiliser un vocabulaire clair et spécifique

### 4. Catégorie suggérée
Suggérez la catégorie la plus appropriée parmi :
- Électronique
- Mobilier
- Véhicules
- Outils
- Équipement sportif
- Appareils électroménagers
- Matériel informatique
- Autre

## Format de réponse obligatoire

Répondez **exclusivement** au format JSON suivant :

{
  "labelsPrincipaux": ["label1", "label2", "label3"],
  "labelsSecondaires": ["label1", "label2", "label3"],
  "description": "Description précise de l'objet principal",
  "categorieSuggeree": "Nom de la catégorie"
}

### Règles strictes

- Aucun texte explicatif, pas de markdown, pas de bloc ```json
- Si une donnée est absente, laisser le champ vide "" ou un tableau vide []
- Respecter **exactement** la structure JSON donnée
- Les labels doivent être en français, en minuscules, sans accents si possible
- Les labelsPrincipaux sont OBLIGATOIRES et doivent identifier l'objet principal
- La description doit être concise et se concentrer sur l'objet principal uniquement
- Si l'image ne contient pas d'objet identifiable, retourner des tableaux vides
PROMPT;
    }

    /**
     * Recherche des objets dans la base de données en utilisant les labels extraits
     * avec un système de scoring pour améliorer la précision
     *
     * @param array $labelsPrincipaux Labels principaux extraits de l'image
     * @param array $labelsSecondaires Labels secondaires extraits de l'image
     * @param string|null $categorieSuggeree Catégorie suggérée
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function searchByLabels(
        array $labelsPrincipaux = [],
        array $labelsSecondaires = [],
        ?string $categorieSuggeree = null
    ): \Illuminate\Database\Eloquent\Collection {
        // Compatibilité avec l'ancien format
        if (empty($labelsPrincipaux) && empty($labelsSecondaires)) {
            return collect();
        }

        $minBalance = config('services.balance.min_balance_for_listing', 5000);
        $allLabels = array_merge($labelsPrincipaux, $labelsSecondaires);

        // Récupérer tous les objets candidats
        $query = \App\Models\Objet::with(['categorie', 'conditions', 'admin'])
            ->where('disponible', true)
            ->whereHas('admin', fn($q) => $q->canListObjects($minBalance));

        // Filtrer par catégorie suggérée si disponible
        if (!empty($categorieSuggeree)) {
            $query->whereHas('categorie', function($q) use ($categorieSuggeree) {
                $q->where('nom', 'like', '%' . $categorieSuggeree . '%');
            });
        }

        // Recherche dans le nom et la description (au moins un label principal doit correspondre)
        if (!empty($labelsPrincipaux)) {
            $query->where(function($q) use ($labelsPrincipaux) {
                foreach ($labelsPrincipaux as $label) {
                    $q->orWhere('nom', 'like', '%' . $label . '%')
                      ->orWhere('description', 'like', '%' . $label . '%');
                }
            });
        } else {
            // Fallback si pas de labels principaux
            $query->where(function($q) use ($allLabels) {
                foreach ($allLabels as $label) {
                    $q->orWhere('nom', 'like', '%' . $label . '%')
                      ->orWhere('description', 'like', '%' . $label . '%');
                }
            });
        }

        $objets = $query->limit(50)->get();

        // Calculer un score de pertinence pour chaque objet
        $objetsAvecScore = $objets->map(function($objet) use ($labelsPrincipaux, $labelsSecondaires, $categorieSuggeree) {
            $score = 0;
            
            // Score pour les labels principaux (poids élevé)
            foreach ($labelsPrincipaux as $label) {
                $labelLower = mb_strtolower($label);
                $nomLower = mb_strtolower($objet->nom);
                $descLower = mb_strtolower($objet->description ?? '');
                
                // Correspondance exacte dans le nom = score élevé
                if (strpos($nomLower, $labelLower) !== false) {
                    $score += 10;
                }
                // Correspondance dans la description = score moyen
                if (strpos($descLower, $labelLower) !== false) {
                    $score += 5;
                }
            }
            
            // Score pour les labels secondaires (poids moyen)
            foreach ($labelsSecondaires as $label) {
                $labelLower = mb_strtolower($label);
                $nomLower = mb_strtolower($objet->nom);
                $descLower = mb_strtolower($objet->description ?? '');
                
                if (strpos($nomLower, $labelLower) !== false) {
                    $score += 3;
                }
                if (strpos($descLower, $labelLower) !== false) {
                    $score += 1;
                }
            }
            
            // Bonus si la catégorie correspond
            if (!empty($categorieSuggeree) && $objet->categorie) {
                $categorieLower = mb_strtolower($objet->categorie->nom);
                $categorieSuggereeLower = mb_strtolower($categorieSuggeree);
                if (strpos($categorieLower, $categorieSuggereeLower) !== false) {
                    $score += 5;
                }
            }
            
            // Bonus si plusieurs labels principaux correspondent
            $matchesPrincipaux = 0;
            foreach ($labelsPrincipaux as $label) {
                $labelLower = mb_strtolower($label);
                $nomLower = mb_strtolower($objet->nom);
                $descLower = mb_strtolower($objet->description ?? '');
                if (strpos($nomLower, $labelLower) !== false || strpos($descLower, $labelLower) !== false) {
                    $matchesPrincipaux++;
                }
            }
            if ($matchesPrincipaux >= 2) {
                $score += 5; // Bonus pour plusieurs correspondances
            }
            
            $objet->relevance_score = $score;
            return $objet;
        });

        // Trier par score décroissant et prendre les 20 meilleurs
        $objetsTries = $objetsAvecScore->sortByDesc('relevance_score')->take(20);

        Log::info('🎯 Résultats triés par pertinence', [
            'total_candidats' => $objets->count(),
            'objets_retournes' => $objetsTries->count(),
            'scores' => $objetsTries->map(function($o) {
                return ['id' => $o->id, 'nom' => $o->nom, 'score' => $o->relevance_score];
            })->values()->toArray()
        ]);

        return $objetsTries->values();
    }
}
