<?php

namespace App\Http\Controllers;

use App\Services\ApiNewsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\ApiService;
use App\Models\suscriptores;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $noticias = DB::table('noticias')->where('status','=', 1) ->orderBy('fecha', 'desc')->limit(3)->get();
        //return $noticias;
        return view("home", compact('noticias'));
    }

    private ApiNewsletter $apiService;

    public function __construct(ApiNewsletter $apiService)
    {
        $this->apiService = $apiService;
    }


    public function enviar(Request $request)
    {
        // =====================================================
        // VALIDACIÓN DE DATOS DEL FORMULARIO
        // =====================================================
    
        $validated = $request->validate([
            'name' => 'nullable|string|max:90',
    
            'email' => 'required|email:rfc,dns|max:60',
    
            'telefono' => [
                'required',
                'digits:10',
            ],
    
            // reCAPTCHA v3
            'g-recaptcha-response' => 'required|string',
        ]);
    
    
        // =====================================================
        // VALIDAR reCAPTCHA v3
        // =====================================================
    
        try {
    
            $recaptchaResponse = Http::asForm()->post(
                'https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $validated['g-recaptcha-response'],
                    'remoteip' => $request->ip(),
                ]
            );
    
            $recaptcha = $recaptchaResponse->json();
    
            // Log para poder revisar el resultado
            \Log::info('reCAPTCHA v3 resultado', $recaptcha);
    
    
            // =================================================
            // VALIDAR RESPUESTA DE GOOGLE
            // =================================================
    
            if (
                !isset($recaptcha['success']) ||
                $recaptcha['success'] !== true
            ) {
    
                return response()->json([
                    'success' => false,
                    'message' => 'No fue posible validar el reCAPTCHA.'
                ], 422);
            }
    
    
            // =================================================
            // VALIDAR SCORE
            // =================================================
    
            $score = $recaptcha['score'] ?? 0;
    
            if ($score < 0.5) {
    
                return response()->json([
                    'success' => false,
                    'message' => 'La verificación de seguridad no fue aprobada.'
                ], 422);
            }
    
    
            // =================================================
            // VALIDAR ACTION
            // =================================================
    
            if (
                isset($recaptcha['action']) &&
                $recaptcha['action'] !== 'contact'
            ) {
    
                return response()->json([
                    'success' => false,
                    'message' => 'La acción de reCAPTCHA no es válida.'
                ], 422);
            }
    
    
        } catch (\Exception $e) {
    
            \Log::error(
                'Error validando reCAPTCHA v3',
                [
                    'error' => $e->getMessage()
                ]
            );
    
            return response()->json([
                'success' => false,
                'message' => 'No fue posible validar el reCAPTCHA. Intenta nuevamente.'
            ], 500);
        }
    
    
        // =====================================================
        // TELÉFONO
        // =====================================================
    
        $telefono = '52' . $validated['telefono'];
    
    
        // =====================================================
        // DATOS PARA EL API EXTERNO
        // =====================================================
    
        $fromData = [
    
            'token_agencia' =>
                'vv0ftm7mzhnesn1flsnd4qghn5f4v9nya653vnva5uo9n87sjh',
    
            'email' =>
                $validated['email'],
    
            'name' =>
                $validated['name'] ?? ' ',
    
            'lastname' =>
                $validated['name'] ?? ' ',
    
            'telefono' =>
                $telefono,
    
            'promo' =>
                'all',
    
            'modelo' =>
                '',
    
            'variables' => [
    
                'MODELO_VERSION' => '',
                'MODELO' => '',
                'VIN' => '',
                'YEAR' => '',
                'DOB' => ''
            ]
        ];
    
    
        // =====================================================
        // GUARDAR DATOS EN DB
        // =====================================================
    
        $suscriptor = suscriptores::create([
    
            'Nombre' => $validated['name'] ?? '',
    
            'Email' => $validated['email'],
    
            'Telefono' => $telefono,
    
           'FromData' => json_encode(
                    $fromData,
                    JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
                ),
    
            'Envio' => 0
        ]);
    
    
        // =====================================================
        // LLAMADA AL API EXTERNO
        // =====================================================
    
        try {
    
            $response = Http::withHeaders([
                'Content-Type' => 'application/json'
            ])->post(
                'https://www.adpdev.com/cs/api/hook/nueva-carta/5dd3e474f6e08e3316ce5e3bc36c666e',
                $fromData
            );
    
    
            // =================================================
            // VALIDAR RESPUESTA DEL API
            // =================================================
    
            if (!$response->successful()) {
    
                $suscriptor->update([
    
                    'ToData' => json_encode(
                            $response->json(),
                            JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
                        ),
    
                    'Envio' => 0
                ]);
    
                return response()->json([
    
                    'success' => true,
                    'message' => 'Los datos fueron guardados.',
                    'id' => $suscriptor->ID
    
                ], 500);
            }
    
    
            // =================================================
            // GUARDAR RESPUESTA EXITOSA
            // =================================================
    
            $suscriptor->update([
    
                'ToData' => json_encode(
                            $response->json(),
                            JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
                        ),
    
                'Envio' => 1
            ]);
    
    
            // =================================================
            // RESPUESTA AL FRONTEND
            // =================================================
            
            return response()->json([
    
                'success' => true,
                'message' => 'Suscripción guardada y enviada correctamente',
                'id' => $suscriptor->ID
            ]);
    
    
        }
        catch (\Exception $e) {

            \Log::error(
                'Error enviando suscriptor al API',
                [
                    'id' => $suscriptor->ID,
                    'error' => $e->getMessage()
                ]
            );
        
            return response()->json([
                'success' => true,
                'message' => 'Los datos fueron guardados.',
                'id' => $suscriptor->ID
            ], 500, [], JSON_INVALID_UTF8_SUBSTITUTE);
        }
        // catch (\Exception $e) {
    
        //     // =================================================
        //     // ERROR API EXTERNO
        //     // =================================================
    
        //     \Log::error(
        //         'Error enviando suscriptor al API',
        //         [
        //             'id' => $suscriptor->ID,
        //             'error' => $e->getMessage()
        //         ]
        //     );
    
    
        //     return response()->json([
    
        //         'success' => false,
    
        //         'message' => 'Los datos fueron guardados, pero ocurrió un error al enviarlos al API.',
    
        //         'id' => $suscriptor->ID
    
        //     ], 500);
        // }
    }


    // public function enviar(Request $request)
    // {
    //     // Validaci贸n backend
    //     $validated = $request->validate([
    //         'name' => 'nullable|string|max:90',
    //         'email' => 'required|email:rfc,dns|max:60',
    //          'telefono' => [
    //                 'required',
    //                 'digits:10', // exactamente 10 d铆gitos
    //             ],
    //     ]);
    //     $telefono = '52' . $validated['telefono'];
    //     // Datos a enviar al API
    //     $fromData = [
    //         'token_agencia' => 'vv0ftm7mzhnesn1flsnd4qghn5f4v9nya653vnva5uo9n87sjh',
    //         'email' => $validated['email'],
    //         'name' => $validated['name'] ?? ' ',
    //         'lastname' => $validated['name'] ?? ' ',
    //         "telefono" => $telefono ?? '',    
    //         'promo' => 'all',
    //         'modelo' => '',
    //         'variables' => [
    //             'MODELO_VERSION' => '',
    //             'MODELO' => '',
    //             'VIN' => '',
    //             'YEAR' => '',
    //             'DOB' => ''
    //         ]
    //     ];

    //     // Guardar datos enviados en DB
    //     $suscriptor = suscriptores::create([
    //         'Nombre' => $validated['name'] ?? '',
    //         'Email' => $validated['email'],
    //         "Telefono" => $telefono,
    //         'FromData' => json_encode($fromData),
    //         'Envio' => 0
    //     ]);

    //     // Llamada al API externo
    //     try {
    //         $response = Http::withHeaders([
    //             'Content-Type' => 'application/json'
    //         ])->post('https://www.adpdev.com/cs/api/hook/nueva-carta/5dd3e474f6e08e3316ce5e3bc36c666e', $fromData);

    //         // Guardar respuesta en ToData y marcar Envio
    //         $suscriptor->update([
    //             'ToData' => json_encode($response->json()),
    //             'Envio' => 1
    //         ]);

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Suscripci贸n guardada y enviada correctamente',
    //             'id' => $suscriptor->ID
    //         ]);

    //     } catch (\Exception $e) {
    //         // En caso de error solo guardamos lo enviado
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error al enviar al API: ' . $e->getMessage(),
    //             'id' => $suscriptor->ID
    //         ], 500);
    //     }
    // }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
