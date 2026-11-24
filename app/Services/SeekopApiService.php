<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Envio de prospectos (leads) a Seekop / SICOP Consulting en formato ADF/JSON.
 *
 * Documentacion: "SEEKOP JSON LECUMBERRI.pdf"
 *   - Metodo: POST
 *   - Header obligatorio: X-API-KEY
 *   - Respuesta OK: HTTP 200  {"status":"ok"}
 *
 * Campos obligatorios del ADF:
 *   vehicle/interest, vehicle/status, customer/contact/email,
 *   customer/contact/phone, vendor/source, vendor/id
 */
class SeekopApiService
{
    /**
     * Envia un prospecto a Seekop.
     *
     * @param array $lead
     *   nombre      (string)  Nombre del prospecto
     *   apellidos   (string)  Apellidos (paterno y materno)
     *   email       (string)  Correo obligatorio
     *   telefono    (string)  Telefono de 10 digitos (sin 52)
     *   modelo      (string)  Modelo de interes (ZEEKR 001, ZEEKR X, ZEEKR 7X...)
     *   comentarios (string)  Comentarios u observaciones
     *   origen      (string)  Formulario cotizacion, prueba de manejo, etc.
     *   id          (string)  IdLead recomendado (si no se pasa, se genera)
     *
     * @return array ['error' => bool, 'status' => int|null, 'message' => string, 'response' => mixed]
     */
    public function sendProspect(array $lead): array
    {
        $cfg = config('services.seekop');

        // vendor.source y vendor.id son obligatorios: sin ellos Seekop rechaza el lead
        if (empty($cfg['source']) || empty($cfg['vendor_id'])) {
            Log::warning('Seekop: envio omitido, faltan vendor.source y/o vendor.id en config/services.php');

            return [
                'error' => true,
                'status' => null,
                'message' => 'Seekop no configurado: falta vendor.source / vendor_id.',
                'response' => null,
            ];
        }

        $email = trim((string) ($lead['email'] ?? ''));
        $telefono = preg_replace('/\D/', '', (string) ($lead['telefono'] ?? ''));

        // Seekop exige correo y telefono: sin ellos no tiene sentido enviar
        if ($email === '' || $telefono === '') {
            Log::warning('Seekop: envio omitido, falta correo o telefono', [
                'origen' => $lead['origen'] ?? '',
            ]);

            return [
                'error' => true,
                'status' => null,
                'message' => 'Seekop requiere correo y telefono.',
                'response' => null,
            ];
        }

        // Separar apellido paterno / materno (Seekop usa3 partes de nombre)
        $partes = preg_split('/\s+/', trim((string) ($lead['apellidos'] ?? '')));
        $paterno = $partes[0] ?? '';
        $materno = $partes[1] ?? '';

        $idLead = (string) ($lead['id'] ?? date('YmdHis'));

        $payload = [
            'prospect' => [
                'status' => 'new',
                'id' => mb_substr($idLead, 0, 15),
                'requestdate' => date('Y-m-d H:i:s'),
                'vehicle' => [
                    'interest' => 'buy',
                    'status' => 'new',
                    'make' => (string) ($cfg['make'] ?? 'ZEEKR'),
                    'model' => mb_substr(trim((string) ($lead['modelo'] ?? '')), 0, 20),
                    'trim' => mb_substr(trim((string) ($lead['version'] ?? '')), 0, 50),
                    'year' => (string) date('Y'),
                    'colorcombination' => [
                        'exteriorcolor' => '',
                        'interiorcolor' => '',
                    ],
                ],
                'customer' => [
                    'contact' => [
                        'name' => [
                            ['part' => 'first', 'value' => mb_substr(trim((string) ($lead['nombre'] ?? '')), 0, 100)],
                            ['part' => 'middle', 'value' => mb_substr($paterno, 0, 100)],
                            ['part' => 'last', 'value' => mb_substr($materno, 0, 100)],
                        ],
                        'email' => mb_substr($email, 0, 500),
                        'phone' => [$telefono],
                    ],
                    'campaign' => mb_substr(trim((string) ($lead['campana'] ?? '')), 0, 20),
                    'medium' => [
                        mb_substr(trim((string) ($lead['medio'] ?? '')), 0, 12),
                        mb_substr(trim((string) ($lead['campana'] ?? '')), 0, 20),
                    ],
                    'comments' => mb_substr(trim((string) ($lead['comentarios'] ?? '')), 0, 500),
                    'origin' => mb_substr(trim((string) ($lead['origen'] ?? 'Formulario')), 0, 25),
                ],
                'vendor' => [
                    'source' => (string) $cfg['source'],
                    'id' => (string) $cfg['vendor_id'],
                    'name' => (string) ($cfg['vendor_name'] ?? ''),
                ],
            ],
            'provider' => [
                'name' => (string) ($cfg['provider_name'] ?? ''),
            ],
        ];

        try {
            $response = Http::withHeaders([
                'X-API-KEY' => (string) $cfg['api_key'],
                'Accept' => 'application/json',
            ])
                ->timeout(15)
                ->post((string) $cfg['endpoint'], $payload);

            $status = $response->status();

            if ($response->successful()) {
                Log::info('Seekop: prospecto enviado', [
                    'id' => $idLead,
                    'origen' => $lead['origen'] ?? '',
                    'status' => $status,
                    'respuesta' => $response->json(),
                ]);

                return [
                    'error' => false,
                    'status' => $status,
                    'message' => 'ok',
                    'response' => $response->json(),
                ];
            }

            Log::error('Seekop: la API rechazo el lead', [
                'id' => $idLead,
                'origen' => $lead['origen'] ?? '',
                'status' => $status,
                'body' => mb_substr((string) $response->body(), 0, 500),
            ]);

            return [
                'error' => true,
                'status' => $status,
                'message' => 'La API de Seekop respondio HTTP ' . $status . '.',
                'response' => $response->json(),
            ];
        } catch (\Exception $e) {
            // Nunca se propaga: el formulario no debe fallar por Seekop
            Log::error('Seekop: error de conexion', [
                'id' => $idLead,
                'origen' => $lead['origen'] ?? '',
                'error' => $e->getMessage(),
            ]);

            return [
                'error' => true,
                'status' => null,
                'message' => $e->getMessage(),
                'response' => null,
            ];
        }
    }
}
