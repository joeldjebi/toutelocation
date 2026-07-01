<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class JekoPaymentService
{
    private string $apiUrl;
    private string $storeId;
    private ?string $apiKeyId;
    private ?string $apiKey;

    private ?string $deviceId;

    public function __construct()
    {
        $this->apiUrl = config('services.jeko.api_url', 'https://api.jeko.africa/partner_api');
        $this->storeId = config('services.jeko.store_id');
        $this->apiKeyId = config('services.jeko.api_key_id');
        $this->apiKey = config('services.jeko.api_key');
        $this->deviceId = config('services.jeko.device_id');
    }

    /**
     * Exécute une requête cURL JSON (pour reproduire exactement les commandes curl).
     *
     * @return array{status:int, raw:string, json:array|null, error:string|null}
     */
    private function curlJson(string $method, string $url, ?array $payload, array $headers, int $timeoutSeconds = 30): array
    {
        $ch = curl_init($url);
        if ($ch === false) {
            return ['status' => 0, 'raw' => '', 'json' => null, 'error' => 'curl_init a échoué'];
        }

        $headerLines = [];
        foreach ($headers as $name => $value) {
            $headerLines[] = $name . ': ' . $value;
        }

        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => $headerLines,
            CURLOPT_TIMEOUT => $timeoutSeconds,
        ];

        if ($payload !== null) {
            $json = json_encode($payload, JSON_UNESCAPED_UNICODE);
            $options[CURLOPT_POSTFIELDS] = $json === false ? '{}' : $json;
        }

        curl_setopt_array($ch, $options);

        $raw = (string) curl_exec($ch);
        $errno = curl_errno($ch);
        $error = $errno ? curl_error($ch) : null;
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $decoded = null;
        if ($raw !== '') {
            $tmp = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($tmp)) {
                $decoded = $tmp;
            }
        }

        return [
            'status' => $status,
            'raw' => $raw,
            'json' => $decoded,
            'error' => $error,
        ];
    }

    /**
     * Headers conformes à l'API Partner Jeko.
     * Le curl fourni utilise X-API-KEY, on le considère comme requis.
     */
    private function jekoHeaders(): array
    {
        $headers = [
            'Content-Type' => 'application/json',
        ];

        if ($this->apiKey) {
            $headers['X-API-KEY'] = $this->apiKey;
        }
        // Optionnel (certaines configs l'utilisent)
        if ($this->apiKeyId) {
            $headers['X-API-KEY-ID'] = $this->apiKeyId;
        }

        return $headers;
    }

    /**
     * Pré-vérifications Reversement (contacts + solde store) en parallèle.
     * Utile pour tracer l'historique (et ne pas bloquer la logique métier).
     *
     * @return array{contact:?array,balance:?array,contact_status:?int,balance_status:?int,errors:array}
     */
    public function precheckContactAndBalance(string $name, string $paymentMethod, string $contactNumber): array
    {
        $headers = $this->jekoHeaders();
        $headerLines = [];
        foreach ($headers as $n => $v) {
            $headerLines[] = $n . ': ' . $v;
        }

        $payloadContact = [
            'name' => $name,
            'paymentMethod' => $paymentMethod,
            'identifier' => [
                'number' => $contactNumber,
            ],
        ];

        $urlContacts = $this->apiUrl . '/contacts';
        $urlBalance = $this->apiUrl . '/stores/' . $this->storeId . '/balance';

        $mh = curl_multi_init();
        $chContact = curl_init($urlContacts);
        $chBalance = curl_init($urlBalance);

        $errors = [];
        $contactStatus = null;
        $balanceStatus = null;

        try {
            if ($chContact === false || $chBalance === false || $mh === false) {
                throw new \RuntimeException('curl_init/multi_init a échoué.');
            }

            curl_setopt_array($chContact, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_HTTPHEADER => $headerLines,
                CURLOPT_POSTFIELDS => json_encode($payloadContact, JSON_UNESCAPED_UNICODE),
                CURLOPT_TIMEOUT => 30,
            ]);

            curl_setopt_array($chBalance, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => $headerLines,
                CURLOPT_TIMEOUT => 30,
            ]);

            curl_multi_add_handle($mh, $chContact);
            curl_multi_add_handle($mh, $chBalance);

            $active = null;
            do {
                $mrc = curl_multi_exec($mh, $active);
                if ($active) {
                    curl_multi_select($mh, 1.0);
                }
            } while ($active && $mrc === CURLM_OK);

            $rawContact = (string) curl_multi_getcontent($chContact);
            $rawBalance = (string) curl_multi_getcontent($chBalance);

            $contactStatus = (int) curl_getinfo($chContact, CURLINFO_HTTP_CODE);
            $balanceStatus = (int) curl_getinfo($chBalance, CURLINFO_HTTP_CODE);

            $contactJson = null;
            if ($rawContact !== '') {
                $tmp = json_decode($rawContact, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($tmp)) {
                    $contactJson = $tmp;
                }
            }

            $balanceJson = null;
            if ($rawBalance !== '') {
                $tmp = json_decode($rawBalance, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($tmp)) {
                    $balanceJson = $tmp;
                }
            }

            // Logs step 1/2 (payload + réponse + status HTTP)
            $payloadContactLogged = $payloadContact;
            $contactJsonLogged = is_array($contactJson) ? $contactJson : null;

            Log::info('Jeko step1/2 precheck - contacts', [
                'url' => $urlContacts,
                'method' => 'POST',
                'http_status' => $contactStatus,
                'payload' => $payloadContactLogged,
                'response' => $contactJsonLogged,
            ]);
            Log::info('Jeko step1/2 precheck - balance', [
                'url' => $urlBalance,
                'method' => 'GET',
                'http_status' => $balanceStatus,
                'response' => $balanceJson,
            ]);

            return [
                'contact' => $contactJson,
                'balance' => $balanceJson,
                'contact_status' => $contactStatus,
                'balance_status' => $balanceStatus,
                'errors' => $errors,
                'sent' => [
                    'contacts' => [
                        'url' => $urlContacts,
                        'method' => 'POST',
                        'payload' => $payloadContact,
                    ],
                    'balance' => [
                        'url' => $urlBalance,
                        'method' => 'GET',
                        'payload' => null,
                    ],
                ],
            ];
        } catch (\Throwable $e) {
            $errors[] = $e->getMessage();
            Log::warning('Jeko precheck contacts/balance échoué', ['errors' => $errors]);
            return [
                'contact' => null,
                'balance' => null,
                'contact_status' => $contactStatus,
                'balance_status' => $balanceStatus,
                'errors' => $errors,
                'sent' => [
                    'contacts' => [
                        'url' => $urlContacts,
                        'method' => 'POST',
                        'payload' => $payloadContact,
                    ],
                    'balance' => [
                        'url' => $urlBalance,
                        'method' => 'GET',
                        'payload' => null,
                    ],
                ],
            ];
        } finally {
            if ($chContact) {
                curl_multi_remove_handle($mh, $chContact);
                curl_close($chContact);
            }
            if ($chBalance) {
                curl_multi_remove_handle($mh, $chBalance);
                curl_close($chBalance);
            }
            if ($mh) {
                curl_multi_close($mh);
            }
        }
    }

    /**
     * Identifiant du device pour Jeko : IP de la machine qui fait l'opération.
     * Utilise JEKO_DEVICE_ID si défini, sinon l'IP de la requête ou du serveur.
     */
    private function resolveDeviceId(): string
    {
        if ($this->deviceId !== null && $this->deviceId !== '') {
            return $this->deviceId;
        }
        if (function_exists('request') && request()) {
            $ip = request()->ip();
            if ($ip) {
                return $ip;
            }
        }
        $hostname = gethostname();
        if ($hostname) {
            $ip = gethostbyname($hostname);
            if ($ip && $ip !== $hostname) {
                return $ip;
            }
        }
        return '0.0.0.0';
    }

    /**
     * Créer une demande de paiement
     *
     * @param float $amount Montant en FCFA
     * @param string $reference Référence unique de la transaction
     * @param string $paymentMethod Méthode de paiement (wave, orange, mtn, moov)
     * @param string $successUrl URL de succès
     * @param string $errorUrl URL d'erreur
     * @return array|null
     */
    public function createPaymentRequest(
        float $amount,
        string $reference,
        string $paymentMethod = 'wave',
        string $successUrl = null,
        string $errorUrl = null
    ): ?array {
        try {
            // Convertir le montant en centimes (XOF)
            $amountCents = (int) ($amount * 100);

            // URLs par défaut
            $successUrl = $successUrl ?? route('admin.balance.payment.success');
            $errorUrl = $errorUrl ?? route('admin.balance.payment.error');

            // Format aligné sur l'API Jeko: amountCents, currency, reference, storeId, paymentDetails
            // deviceId = IP de la machine / device qui fait l'opération (ou override via config)
            $paymentData = [
                'paymentMethod' => $paymentMethod,
                'successUrl' => $successUrl,
                'errorUrl' => $errorUrl,
                'deviceId' => $this->resolveDeviceId(),
            ];
            $payload = [
                'amountCents' => $amountCents,
                'currency' => 'XOF',
                'reference' => $reference,
                'storeId' => $this->storeId,
                'paymentDetails' => [
                    'type' => 'redirect',
                    'data' => $paymentData,
                ],
            ];

            $headers = $this->jekoHeaders();

            // Logger le payload envoyé à l'API Jeko
            Log::info('=== PAYLOAD ENVOYÉ À JEKO API ===', [
                'url' => $this->apiUrl . '/payment_requests',
                'method' => 'POST',
                'headers' => array_merge($headers, [
                    'X-API-KEY-ID' => $this->apiKeyId ? '***' : 'none',
                    'X-API-KEY' => $this->apiKey ? '***' : 'none',
                ]),
                'payload' => $payload,
                'timestamp' => now()->toIso8601String(),
            ]);

            $result = $this->curlJson('POST', $this->apiUrl . '/payment_requests', $payload, $headers, 30);

            // Logger la réponse de l'API Jeko
            if ($result['status'] >= 200 && $result['status'] < 300 && is_array($result['json'])) {
                $responseData = $result['json'];

                // Normaliser redirectUrl (l'API peut retourner redirectUrl, redirect_url, payment_url, url)
                $redirectUrl = $responseData['redirectUrl'] ?? $responseData['redirect_url'] ?? $responseData['payment_url'] ?? $responseData['url'] ?? null;
                if ($redirectUrl) {
                    $responseData['redirectUrl'] = $redirectUrl;
                }

                Log::info('=== RÉPONSE JEKO API (SUCCESS) ===', [
                    'status' => $result['status'],
                    'response' => $responseData,
                    'has_redirect_url' => !empty($responseData['redirectUrl']),
                    'timestamp' => now()->toIso8601String(),
                ]);

                return $responseData;
            }

            Log::error('=== RÉPONSE JEKO API (ERROR) ===', [
                'status' => $result['status'],
                'curl_error' => $result['error'],
                'body' => $result['raw'],
                'payload_sent' => $payload,
                'timestamp' => now()->toIso8601String(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('Jeko Payment Service Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }

    /**
     * Vérifier le statut d'une transaction
     *
     * @param string $paymentRequestId ID de la demande de paiement
     * @return array|null
     */
    public function checkPaymentStatus(string $paymentRequestId): ?array
    {
        try {
            $headers = $this->jekoHeaders();

            $url = $this->apiUrl . '/payment_requests/' . $paymentRequestId;
            $result = $this->curlJson('GET', $url, null, $headers, 30);

            if ($result['status'] >= 200 && $result['status'] < 300 && is_array($result['json'])) {
                return $result['json'];
            }

            Log::warning('Jeko Payment Status Check failed', [
                'url' => $url,
                'status' => $result['status'],
                'curl_error' => $result['error'],
                'raw' => $result['raw'],
            ]);
            return null;
        } catch (\Exception $e) {
            Log::error('Jeko Payment Status Check Exception', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Vérifier le statut d'un transfert (reversement) auprès de Jeko.
     * Curl attendu: GET /transfers/{id}
     */
    public function checkTransferStatus(string $transferId): ?array
    {
        try {
            $headers = $this->jekoHeaders();

            $url = $this->apiUrl . '/transfers/' . $transferId;
            $result = $this->curlJson('GET', $url, null, $headers, 30);

            // On renvoie aussi les réponses non-200 si Jeko renvoie un JSON exploitable
            // (ex: 401/404/500), pour audit et affichage côté backoffice.
            if (is_array($result['json'])) {
                return $result['json'];
            }

            Log::warning('Jeko Transfer Status Check failed', [
                'url' => $url,
                'status' => $result['status'],
                'curl_error' => $result['error'],
                'raw' => $result['raw'],
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('Jeko Transfer Status Check Exception', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Mapper l'opérateur vers la méthode de paiement Jeko
     *
     * @param string $operateur Opérateur (wave, orange, mtn, moov, djamo)
     * @return string
     */
    public function mapPaymentMethod(string $operateur): string
    {
        return match ($operateur) {
            'wave' => 'wave',
            'orange' => 'orange',
            'mtn' => 'mtn',
            'moov' => 'moov',
            'djamo' => 'djamo',
            default => 'wave', // Par défaut, utiliser Wave
        };
    }

    /**
     * Effectuer un transfert (reversement) auprès de Jeko.
     * Curl attendu: POST /transfers
     *
     * @param float $amountXof Montant en FCFA
     * @param string $contactId ID de contact Jeko (renvoyé par POST /contacts)
     * @param string $reference Référence (dans ton curl: "2250758754662")
     * @return array{success: true, data: array}|array{success: false, message: string}
     */
    public function transferFunds(float $amountXof, string $contactId, string $reference): array
    {
        try {
            $amountCents = (int) round($amountXof * 100);

            $payload = [
                'storeId' => $this->storeId,
                'reference' => $reference,
                'amountCents' => $amountCents,
                'currency' => 'XOF',
                'contactId' => $contactId,
            ];

            $headers = $this->jekoHeaders();

            Log::info('Jeko transfer request', [
                'url' => $this->apiUrl . '/transfers',
                'method' => 'POST',
                'step' => 'transfer',
                'payload_sent' => $payload,
                'payload_sent_json' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
            ]);

            // Exécuter exactement l'équivalent du curl POST /transfers
            $result = $this->curlJson('POST', $this->apiUrl . '/transfers', $payload, $headers, 30);

            $rawBody = $result['raw'];
            $body = $result['json'] ?? [];
            $status = $result['status'];

            if ($status >= 200 && $status < 300 && is_array($body)) {
                Log::info('Jeko transfer success', [
                    'step' => 'transfer',
                    'http_status' => $status,
                    'response_id' => $body['id'] ?? null,
                    'status' => $body['status'] ?? null,
                    'api_response' => $body,
                    'api_response_raw' => $rawBody,
                ]);
                return [
                    'success' => true,
                    'data' => $body,
                    'http_status' => $status,
                    'raw' => $rawBody,
                    'sent' => [
                        'url' => $this->apiUrl . '/transfers',
                        'method' => 'POST',
                        'payload' => $payload,
                    ],
                ];
            }

            $this->logTransferError($status, $rawBody, $body, $payload);
            $message = $this->parseTransferError($status, $body);
            return [
                'success' => false,
                'message' => $message,
                'http_status' => $status,
                'raw' => $rawBody,
                'data' => $body,
                'sent' => [
                    'url' => $this->apiUrl . '/transfers',
                    'method' => 'POST',
                    'payload' => $payload,
                ],
            ];
        } catch (\Exception $e) {
            Log::error('Jeko transfer exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return ['success' => false, 'message' => 'Erreur réseau ou serveur : ' . $e->getMessage()];
        }
    }

    /**
     * Construit le curl complet (URL, headers avec clés, body JSON) pour la requête transfert.
     */
    private function buildTransferCurl(array $payload, array $headers): string
    {
        $url = $this->apiUrl . '/transfers';
        $lines = [
            'curl --request POST \\',
            "  --url '" . $url . "' \\",
        ];
        foreach ($headers as $name => $value) {
            $lines[] = "  --header '" . $name . ': ' . str_replace("'", "'\\''", (string) $value) . "' \\";
        }
        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $lines[] = "  --data '" . str_replace("'", "'\\''", $json) . "'";
        return implode("\n", $lines);
    }

    /**
     * Log détaillé des erreurs de transfert : payload envoyé + réponse API.
     */
    private function logTransferError(int $status, string $rawBody, array $body, array $payloadSentMasked = []): void
    {
        $errors = $body['errors'] ?? ($body['extras']['errors'] ?? []);
        Log::error('Jeko transfer error (détail)', [
            'http_status' => $status,
            'payload_sent' => $payloadSentMasked,
            'payload_sent_json' => $payloadSentMasked ? json_encode($payloadSentMasked, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) : null,
            'api_response' => $body,
            'api_response_raw' => $rawBody,
            'response_id' => $body['id'] ?? null,
            'response_message' => $body['message'] ?? null,
            'extras' => $body['extras'] ?? null,
            'errors_count' => is_array($errors) ? count($errors) : 0,
            'errors' => $errors,
        ]);
    }

    /**
     * Méthode de paiement Jeko pour transfert: orange, wave, mtn, moov, djamo.
     */
    private function normalizeTransferPaymentMethod(string $operateur): string
    {
        $map = [
            'MTN' => 'mtn',
            'Moov' => 'moov',
            'Orange' => 'orange',
            'Wave' => 'wave',
            'Djamo' => 'djamo',
            'Autre' => 'mtn',
        ];
        return $map[ucfirst(strtolower($operateur))] ?? 'mtn';
    }

    /**
     * Interprète la réponse d'erreur de l'API transfert Jeko.
     */
    private function parseTransferError(int $status, array $body): string
    {
        $id = $body['id'] ?? '';
        $msg = $body['message'] ?? '';
        $extras = $body['extras'] ?? '';

        if ($status === 400 && ($id === 'insufficient_balance' || str_contains((string) $extras, 'balance'))) {
            return 'Solde Jeko insuffisant pour ce virement.';
        }
        if ($status === 401) {
            return 'Non autorisé : vérifiez les clés API (X-API-KEY-ID / X-API-KEY).';
        }
        if ($status === 404 && ($id === 'store_not_found' || str_contains((string) $msg, 'Store'))) {
            return 'Store Jeko introuvable (storeId incorrect).';
        }
        if ($status === 422) {
            $errors = $body['errors'] ?? (is_array($extras) && isset($extras['errors']) ? $extras['errors'] : []);
            $parts = [];
            foreach (is_array($errors) ? $errors : [] as $e) {
                $field = $e['field'] ?? '';
                $rule = $e['rule'] ?? '';
                $m = $e['message'] ?? '';
                $parts[] = $field ? "{$field}: {$m}" : $m;
            }
            $detail = implode(' ; ', $parts) ?: $msg;
            return 'Données invalides : ' . $detail;
        }
        if ($status >= 500) {
            return 'Erreur serveur Jeko. Réessayez plus tard.';
        }

        return $msg ?: 'Le virement Jeko a échoué (HTTP ' . $status . ').';
    }

    /**
     * Récupère le solde du store Jeko (wallet plateforme).
     * GET /stores/{storeId}/balance avec header X-API-KEY.
     *
     * @return array{amount: int, currency: string}|null En cas de succès, null sinon
     */
    public function getStoreBalance(): ?array
    {
        try {
            $headers = $this->jekoHeaders();
            $url = $this->apiUrl . '/stores/' . $this->storeId . '/balance';
            $result = $this->curlJson('GET', $url, null, $headers, 15);

            if ($result['status'] >= 200 && $result['status'] < 300 && is_array($result['json'])) {
                $data = $result['json'];
                if (isset($data['amount']) && isset($data['currency'])) {
                    return [
                        'amount' => (int) $data['amount'],
                        'currency' => (string) $data['currency'],
                    ];
                }
            }

            Log::warning('Jeko getStoreBalance failed', [
                'status' => $result['status'],
                'curl_error' => $result['error'],
                'body' => $result['raw'],
            ]);
            return null;
        } catch (\Exception $e) {
            Log::warning('Jeko getStoreBalance exception', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Normalise un numéro de téléphone pour l'API Jeko (format E.164).
     * Ex: 07 01 02 03 04 -> +2250701020304
     */
    public function normalizePhoneForContact(string $numero): string
    {
        $numero = preg_replace('/\s+/', '', $numero);
        // On normalise en E.164 en conservant le 0 après l'indicatif +225.
        // Ex: 0758754662 => +2250758754662

        // Si le numéro est déjà au format E.164 (avec +225), on le garde tel quel.
        if (str_starts_with($numero, '+225')) {
            return $numero;
        }

        // Si on reçoit un numéro au format "225..." (sans '+'), on ajoute le '+'.
        if (str_starts_with($numero, '225')) {
            return '+' . $numero;
        }

        // Si le numéro commence par '0' (format local), on préfixe '+225' en conservant le '0'.
        if (str_starts_with($numero, '0')) {
            return '+225' . $numero;
        }

        // Cas général: on préfixe +225.
        return '+225' . $numero;
    }
}