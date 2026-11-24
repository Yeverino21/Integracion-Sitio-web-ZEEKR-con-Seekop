<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\contactoCorreo;
use App\Services\LecumberriApiService;
use App\Services\SeekopApiService;
use App\Models\leads;

class YoutubeController extends Controller
{
    protected $apiService;
    protected $seekopService;

    public function __construct(LecumberriApiService $apiService, SeekopApiService $seekopService)
    {
        $this->apiService = $apiService;
        $this->seekopService = $seekopService;
    }

    public function index()
    {
        return view('youtube.index');
    }

    public function sendContact(Request $request)
    {
        // =====================================================
        // 1. VALIDAR DATOS DEL FORMULARIO
        // =====================================================

        $validated = $request->validate([
            'nombre' => 'required|string|min:2|max:120',
            'telefono' => 'required|digits:10',
            'email' => 'nullable|email|max:40',
            'g-recaptcha-response' => 'required|string',
        ], [
            'nombre.required' => 'Ingrese su nombre por favor.',
            'nombre.min' => 'Ingrese su nombre por favor.',
            'telefono.required' => 'Ingrese su WhatsApp por favor.',
            'telefono.digits' => 'Ingrese los 10 dígitos de su WhatsApp.',
            'email.email' => 'Ingrese un correo electrónico válido por favor.',
            'email.max' => 'El correo electrónico debe tener máximo 40 caracteres.',
            'g-recaptcha-response.required' => 'No fue posible validar el CAPTCHA.',
        ]);

        // =====================================================
        // 2. VALIDAR reCAPTCHA V3
        // =====================================================

        if (!$this->captchaValido($request)) {
            return response()->json([
                'message' => 'No fue posible validar la seguridad de la solicitud. Intenta nuevamente.'
            ], 422);
        }

        // =====================================================
        // 3. NOMBRE Y APELLIDOS
        // =====================================================

        $partes = preg_split('/\s+/', trim($validated['nombre']), 2);
        $firstName = $partes[0];
        $lastName = $partes[1] ?? '';
        $email = $validated['email'] ?? '';

        // =====================================================
        // 4. GUARDAR LEAD
        // =====================================================

        $lead = new leads;
        $lead->trato = '1';
        $lead->nombre = mb_substr($firstName, 0, 50);
        $lead->apellidos = mb_substr($lastName, 0, 90);
        $lead->movil = $validated['telefono'];
        $lead->email = $email !== '' ? $email : 'S/N';
        $lead->tipo = 6;
        $lead->vehiculo = 'S/N';
        $lead->vehiculo_interes = 'S/N';
        $lead->acc_refacc_interes = 'S/N';
        $lead->n_servicio = 'S/N';
        $lead->fechacita = null;
        $lead->horacita = 'S/N';
        $lead->kms = 0;
        $lead->mensaje = 'Formulario YouTube';
        $lead->datospersonales = 0;
        $lead->aceptapoliticas = 1;
        $lead->no_promocion = 'S/N';
        $lead->user1 = 'YouTube';
        $lead->user2 = 'S/N';
        $lead->user3 = 0;
        $lead->user4 = 0;
        $lead->user5 = 0;
        $lead->user6 = 0;
        $lead->user7 = '';
        $lead->user8 = 'S/N';
        $lead->save();

        // =====================================================
        // 5. INICIAR CONVERSACIÓN EN RESPOND
        // =====================================================

        $respond = config('services.respond.zeekr');

        $data = [
            'P_telefono' => $validated['telefono'],
            'firstName' => $firstName,
            'lastName' => $lastName,
            'email' => $email !== '' ? $email : 'sincorreo@gmail.com',
        ];

        try {
            $response = $this->apiService->iniciarConversacion(
                $data,
                $respond['plantilla'],
                [$firstName]
            );
        } catch (\Exception $e) {
            $response = [
                'error' => true,
                'message' => $e->getMessage(),
            ];
        }

        $lead->user7 = json_encode($response, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        $lead->save();

        if (!is_array($response) || !empty($response['error'])) {
            Log::error('Error iniciando conversación en Respond (YouTube)', [
                'lead' => $lead->id,
                'response' => $response,
            ]);
        }

        // =====================================================
        // 6. ASIGNAR ETIQUETA EN RESPOND
        // =====================================================

        if (!empty($respond['etiqueta'])) {
            $contactId = $this->contactIdRespond($response);

            // Sin ID en la respuesta de wsRespond se identifica al contacto por teléfono
            $identificador = $contactId
                ? 'id:' . $contactId
                : 'phone:+52' . $validated['telefono'];

            $this->agregarTagRespond($identificador, $respond['etiqueta']);
        }

        // =====================================================
        // 7. AVISO POR CORREO
        // =====================================================

        try {
            Mail::to(['inboxleads@zeekrinterlomas.com'])
                ->bcc([
                    'jose.hernandez@grupolecumberri.com',
                    'gustavo.perez@zeekrinterlomas.com'
                ])
                ->send(new contactoCorreo([
                    'tipo' => 6,
                    'tipolead' => 'Formulario YouTube',
                    'firstName' => $firstName,
                    'lastName' => $lastName,
                    'P_telefono' => $validated['telefono'],
                    'email' => $email !== '' ? $email : 'S/N',
                    'vehiculo_interes' => 'S/N',
                    'mensaje' => 'Solicitud desde el formulario de YouTube',
                    'fechacita' => '',
                    'horacita' => '',
                    'datospersonales' => 0,
                    'aceptapoliticas' => 1,
                ]));
        } catch (\Exception $e) {
            Log::error('Error enviando correo de lead (YouTube)', [
                'lead' => $lead->id,
                'error' => $e->getMessage(),
            ]);
        }

        // =====================================================
        // 7B. ENVIAR A SEEKOP (ADF/JSON)
        // Seekop exige correo: si el formulario no lo trae, el
        // servicio omite el envio y lo registra en el log.
        // =====================================================

        $this->seekopService->sendProspect([
            'id' => $lead->id,
            'nombre' => $firstName,
            'apellidos' => $lastName,
            'email' => $email,
            'telefono' => $validated['telefono'],
            'modelo' => 'S/N',
            'comentarios' => 'Solicitud desde el formulario de YouTube',
            'origen' => 'YouTube',
        ]);

        // =====================================================
        // 8. RESPUESTA
        // =====================================================

        return response()->json([
            'success' => true,
            'message' => 'Gracias, en breve te contactaremos por WhatsApp.',
        ]);
    }

    private function contactIdRespond($response)
    {
        if (!is_array($response)) {
            return null;
        }

        foreach (['contactId', 'ContactID', 'contact_id', 'data.contactId', 'data.id', 'contact.id', 'id'] as $llave) {
            $valor = data_get($response, $llave);

            if (is_numeric($valor)) {
                return $valor;
            }
        }

        return null;
    }

    private function agregarTagRespond($identificador, $tag)
    {
        if (empty($this->apiService->token())) {
            Log::warning('RESPOND - Falta RESPOND_TOKEN en .env, no se asignó tag', [
                'contacto' => $identificador,
                'tag' => $tag,
            ]);

            return false;
        }

        try {

            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $this->apiService->token(),
                'Content-Type' => 'application/json',
            ])->timeout(15)->post(
                'https://api.respond.io/v2/contact/' . $identificador . '/tag',
                [
                    $tag
                ]
            );

            Log::info('RESPOND - Agregar tag', [
                'contacto' => $identificador,
                'tag' => $tag,
                'status' => $response->status(),
                'exitoso' => $response->successful(),
                'respuesta' => $response->body(),
            ]);

            return $response->successful();

        } catch (\Exception $e) {

            Log::error('RESPOND - Error al agregar tag', [
                'contacto' => $identificador,
                'tag' => $tag,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function captchaValido(Request $request): bool
    {
        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $request->input('g-recaptcha-response'),
                    'remoteip' => $request->ip(),
                ]);

            $captcha = $response->json();
        } catch (\Exception $e) {
            Log::error('Error validando reCAPTCHA v3', ['error' => $e->getMessage()]);
            return false;
        }

        if (
            !$response->successful() ||
            empty($captcha['success']) ||
            ($captcha['score'] ?? 0) < 0.5 ||
            (isset($captcha['action']) && $captcha['action'] !== 'youtube')
        ) {
            Log::warning('reCAPTCHA v3 rechazado (YouTube)', ['captcha' => $captcha]);
            return false;
        }

        return true;
    }
}
