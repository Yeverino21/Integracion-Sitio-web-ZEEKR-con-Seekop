<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LecumberriApiService;
use App\Services\SeekopApiService;
use App\Models\leads;
use Illuminate\Support\Facades\Mail;
use App\Mail\contactoCorreo;
use Illuminate\Support\Facades\Http;

class PruebaManejoController extends Controller
{
    protected $apiService;
    protected $seekopService;

    public function __construct(LecumberriApiService $apiService, SeekopApiService $seekopService)
    {
        $this->apiService = $apiService;
        $this->seekopService = $seekopService;
    }

    public function sendContact(Request $request)
    {
        // =====================================================
        // 1. VALIDAR DATOS DEL FORMULARIO
        // =====================================================
    
        $validated = $request->validate([
            'trato' => 'required',
            'firstName' => 'required|string|min:1',
            'lastName' => 'required|string|min:1',
            'P_telefono' => 'required',
            'email' => 'required|email',
            'tipo' => 'required',
            'vehiculo_interes' => 'required',
            'fechac' => 'required',
            'g-recaptcha-response' => 'required',
        ], [
            'trato.required' =>
                'Selecciona un trato.',
    
            'firstName.required' =>
                'Ingrese su nombre por favor.',
    
            'lastName.required' =>
                'Ingrese sus apellidos por favor.',
    
            'P_telefono.required' =>
                'Ingrese su teléfono móvil por favor.',
    
            'email.required' =>
                'Ingrese un correo electrónico por favor.',
    
            'email.email' =>
                'Ingrese un correo electrónico válido por favor.',
    
            'tipo.required' =>
                'El tipo de solicitud es obligatorio.',
    
            'vehiculo_interes.required' =>
                'Debes seleccionar un modelo.',
    
            'fechac.required' =>
                'Ingresa una fecha y hora de la cita.',
    
            'g-recaptcha-response.required' =>
                'No fue posible validar reCAPTCHA.',
        ]);
    
    
        // =====================================================
        // 2. VALIDAR reCAPTCHA V3 CON GOOGLE
        // =====================================================
    
        try {
    
            $response = Http::asForm()
                ->timeout(10)
                ->post(
                    'https://www.google.com/recaptcha/api/siteverify',
                    [
                        'secret' =>
                            config('services.recaptcha.secret_key'),
    
                        'response' =>
                            $request->input(
                                'g-recaptcha-response'
                            ),
    
                        'remoteip' =>
                            $request->ip(),
                    ]
                );
    
            $captcha = $response->json();
    
        } catch (\Exception $e) {
    
            \Log::error(
                'Error validando reCAPTCHA v3',
                [
                    'error' => $e->getMessage()
                ]
            );
    
            return response()->json([
                'message' =>
                    'No fue posible validar el CAPTCHA. Intenta nuevamente.'
            ], 422);
        }
    
    
        // =====================================================
        // 3. VALIDAR RESPUESTA DE GOOGLE
        // =====================================================
    
        if (
            !$response->successful() ||
            empty($captcha['success']) ||
            $captcha['success'] !== true
        ) {
    
            \Log::warning(
                'reCAPTCHA v3 rechazado',
                [
                    'captcha' => $captcha
                ]
            );
    
            return response()->json([
                'message' =>
                    'La validación reCAPTCHA no fue correcta. Intenta nuevamente.'
            ], 422);
        }
    
    
        // =====================================================
        // 4. VALIDAR SCORE
        // =====================================================
    
        $score = $captcha['score'] ?? 0;
    
        if ($score < 0.5) {
    
            \Log::warning(
                'reCAPTCHA v3 score bajo',
                [
                    'score' => $score,
                    'action' => $captcha['action'] ?? null,
                    'hostname' => $captcha['hostname'] ?? null
                ]
            );
    
            return response()->json([
                'message' =>
                    'No fue posible validar la seguridad de la solicitud.'
            ], 422);
        }
    
    
        // =====================================================
        // 5. VALIDAR ACTION
        // =====================================================
    
        if (
            isset($captcha['action']) &&
            $captcha['action'] !== 'contact'
        ) {
    
            \Log::warning(
                'reCAPTCHA action incorrecta',
                [
                    'action' => $captcha['action']
                ]
            );
    
            return response()->json([
                'message' =>
                    'La validación de seguridad no es válida.'
            ], 422);
        }
    
    
        // =====================================================
        // 6. GUARDAR DATOS POR DEFECTO
        // =====================================================
    
        if (
            $request->input("vehiculo") === "" ||
            $request->input("vehiculo") === null
        ) {
    
            $leadVehiculo = "S/N";
            $request->merge([
                'vehiculo' => 'S/N'
            ]);
    
        } else {
    
            $leadVehiculo =
                $request->input("vehiculo");
        }
    
    
        if (
            $request->input("kms") === "" ||
            $request->input("kms") === null
        ) {
    
            $leadKms = "0";
    
            $request->merge([
                'kms' => '0'
            ]);
    
        } else {
    
            $leadKms =
                $request->input("kms");
        }
    
    
        // =====================================================
        // 7. FECHA Y HORA DE LA CITA
        // =====================================================
    
        $fechaHora =
            $request->input("fechac");
    
        $fecha =
            date(
                'Y-m-d',
                strtotime($fechaHora)
            );
    
        $hora =
            date(
                'H:i',
                strtotime($fechaHora)
            );
    
        $request->merge([
            'fechacita' => $fecha,
            'horacita' => $hora
        ]);
    
    
        // =====================================================
        // 8. DATOS PERSONALES
        // =====================================================
    
        $datospersonales =
            $request->input("recibir") === "on"
                ? 1
                : 0;
    
        $aceptapoliticas =
            $request->input("Privacy") === "on"
                ? 1
                : 0;
    
        $request->merge([
            'datospersonales' =>
                $datospersonales,
    
            'aceptapoliticas' =>
                $aceptapoliticas
        ]);
    
    
        // =====================================================
        // 9. USER1
        // =====================================================
    
        if (
            $request->input("user1") === "" ||
            $request->input("user1") === null
        ) {
    
            $user1 = "S/N";
    
            $request->merge([
                'user1' => 'S/N'
            ]);
    
        } else {
    
            $user1 =
                $request->input("user1");
        }
    
    
        // =====================================================
        // 10. CREAR LEAD
        // =====================================================
    
        $lead = new leads;
    
        $lead->trato =
            $request->input("trato");
    
        $lead->nombre =
            $request->input("firstName");
    
        $lead->apellidos =
            $request->input("lastName");
    
        $lead->movil =
            $request->input("P_telefono");
    
        $lead->email =
            $request->input("email");
    
        $lead->tipo =
            $request->input("tipo");
    
        $lead->vehiculo =
            $leadVehiculo;
    
        $lead->vehiculo_interes =
            $request->input("vehiculo_interes");
    
        $lead->acc_refacc_interes =
            $request->input("acc_refacc_interes");
    
        $lead->n_servicio =
            $request->input("n_servicio");
    
        $lead->fechacita =
            $fecha;
    
        $lead->horacita =
            $hora;
    
        $lead->kms =
            $leadKms;
    
        $lead->mensaje =
            $request->input("mensaje");
    
        $lead->fecha =
            $request->input("fecha");
    
        $lead->datospersonales =
            $datospersonales;
    
        $lead->aceptapoliticas =
            $aceptapoliticas;
    
        $lead->no_promocion =
            $request->input("no_promocion");
    
        $lead->user1 =
            $user1;
    
        $lead->user2 =
            $request->input("user2");
    
        $lead->user3 =
            $request->input("user3");
    
        $lead->user4 =
            $request->input("user4");
    
        $lead->user5 =
            $request->input("user5");
    
        $lead->user6 =
            $request->input("user6");
    
        $lead->user7 =
            "";
    
        $lead->user8 =
            $request->input("user8");
    
        $lead->save();
    
    
        // =====================================================
        // 11. DETERMINAR TIPO DE LEAD
        // =====================================================
    
        $tipolead = "";
    
        if ($request->input("tipo") == 1) {
    
            $tipolead =
                "Agenda prueba de Manejo";
    
        } elseif ($request->input("tipo") == 2) {
    
            $tipolead =
                "Quiero un ZEEKR - Configurador";
    
        } elseif ($request->input("tipo") == 3) {
    
            $tipolead =
                "Cotiza tu ZEEKR - Simulador de Crédito";
    
        } elseif ($request->input("tipo") == 4) {
    
            $tipolead =
                "Contactar a servicio";
        }
    
    
        $request->merge([
            'tipolead' => $tipolead
        ]);
    
    
        // =====================================================
        // 12. PREPARAR DATOS PARA EL CORREO
        // =====================================================
    
        $data = $request->all();
    
    
        // =====================================================
        // 13. ENVIAR CORREO
        // =====================================================
    
        Mail::to(
            "inboxleads@zeekrinterlomas.com"
        )
        ->cc(
            "gustavo.perez@zeekrinterlomas.com"
        )
        ->bcc([
            'jose.hernandez@grupolecumberri.com'
        ])
        ->send(
            new contactoCorreo($request)
        );
    
    
        // =====================================================
        // 14. ENVIAR AL API
        // =====================================================
    
        $response =
            $this->apiService->sendContactData(
                $request->all(),
                "prueba_de_manejo",
                $data['firstName'],
                $data['vehiculo_interes'],
                $data['fechacita'],
                $data['horacita'] . " hrs"
            );


        // =====================================================
        // 14B. ENVIAR A SEEKOP (ADF/JSON)
        // =====================================================

        $origenMap = [
            1 => 'Prueba de manejo',
            2 => 'Configurador',
            3 => 'Simulador credito',
            4 => 'Contacto servicio',
        ];

        $this->seekopService->sendProspect([
            'id' => $lead->id,
            'nombre' => $request->input('firstName'),
            'apellidos' => $request->input('lastName'),
            'email' => $request->input('email'),
            'telefono' => $request->input('P_telefono'),
            'modelo' => $request->input('vehiculo_interes'),
            'comentarios' => trim(
                ($request->input('mensaje') ?: '')
                . (($fecha && $hora) ? " Cita: {$fecha} {$hora}" : '')
            ),
            'origen' => $origenMap[$request->input('tipo')] ?? 'Prueba de manejo',
        ]);


        // =====================================================
        // 15. RESPUESTA
        // =====================================================
    
        return response()->json($response);
    }
    // public function sendContact(Request $request)
    // {
    //     $lead = new leads;
    //     $lead->trato = $request->input("trato");
    //     $lead->nombre = $request->input("firstName");
    //     $lead->apellidos = $request->input("lastName");
    //     $lead->movil = $request->input("P_telefono");
    //     $lead->email = $request->input("email");
    //     $lead->tipo = $request->input("tipo");
    //     if ($request->input("vehiculo") == "" || $request->input("vehiculo") == NULL) {
    //         $lead->vehiculo = "S/N";
    //         $request['vehiculo'] = "S/N";
    //     } else {
    //         $lead->vehiculo = $request->input("vehiculo");
    //     }
    //     $lead->vehiculo_interes = $request->input("vehiculo_interes");
    //     $lead->acc_refacc_interes = $request->input("acc_refacc_interes");
    //     $lead->n_servicio = $request->input("n_servicio");
    //     $fechaHora = $request->input("fechac");
    //     $fecha = date('Y-m-d', strtotime($fechaHora)); // Obtiene solo la fecha
    //     $hora = date('H:i', strtotime($fechaHora)); // Obtiene solo la hora
    //     $lead->fechacita = $fecha;
    //     $lead->horacita = $hora;
    //     $request['fechacita'] = $fecha;
    //     $request['horacita'] = $hora;

    //     if ($request->input("kms") == "" || $request->input("kms") == NULL) {
    //         $lead->kms = "0";
    //         $request['kms'] = "0";
    //     } else {
    //         $lead->kms = $request->input("kms");
    //     }

    //     $lead->mensaje = $request->input("mensaje");
    //     $lead->fecha = $request->input("fecha");
    //     if($request->input("recibir") == "on"){
    //         $lead->datospersonales  = 1;
    //         $request['datospersonales'] = 1;
    //     }else{
    //         $lead->datospersonales = 0;
    //         $request['datospersonales']= 0;
    //     }
    //     if($request->input("Privacy") == "on"){
    //         $lead->aceptapoliticas = 1;
    //         $request['aceptapoliticas']= 1;
    //     }else{
    //         $lead->aceptapoliticas = 0;
    //         $request['aceptapoliticas']= 0;
    //     }
        
    //     $lead->no_promocion = $request->input("no_promocion");
    //     if ($request->input("user1") == "" || $request->input("kms") == NULL) {
    //         $lead->user1 = "S/N";
    //         $request['user1'] = "S/N";
    //     } else {
    //         $lead->user1 = $request->input("user1");
    //     }
    //     $lead->user2 = $request->input("user2");
    //     $lead->user3 = $request->input("user3");
    //     $lead->user4 = $request->input("user4");
    //     $lead->user5 = $request->input("user5");
    //     $lead->user6 = $request->input("user6");
    //     $lead->user7 = "";
    //     $lead->user8 = $request->input("user8");
    //     $lead->save();
    //     $lead = leads::all();

    //     //return $request;

    //     $tipolead = "";

    //     if ($request->input("tipo") == 1) {
    //         $tipolead = "Agenda prueba de Manejo";

    //     } else if ($request->input("tipo") == 2) {
    //         $tipolead = "Quiero un ZEEKR - Configurador";

    //     } else if ($request->input("tipo") == 3) {
    //         $tipolead = "Cotiza tu ZEEKR - Simulador de Crédito";

    //     } else if ($request->input("tipo") == 4) {
    //         $tipolead = "Contactar a servicio";

    //     } 

    //     $request->request->add(['tipolead' => $tipolead]);
    //     //return $request;
    //     $data = $request->validate([
    //         'trato' => 'required',
    //         'firstName' => 'required',
    //         'lastName' => 'required',
    //         'P_telefono' => 'required',
    //         'email' => 'required',
    //         'tipo' => 'required',
    //         'vehiculo' => 'required',
    //         'vehiculo_interes' => 'required',
    //         'acc_refacc_interes' => 'required',
    //         'n_servicio' => 'required',
    //         'kms' => 'required',
    //         'mensaje' => 'required',
    //         'fecha' => 'required',
    //         'datospersonales' => 'required',
    //         'aceptapoliticas' => 'required',
    //         'no_promocion' => 'required',
    //         'user1' => 'required',
    //         'user2' => 'required',
    //         'user3' => 'required',
    //         'user4' => 'required',
    //         'user5' => 'required',
    //         'user6' => 'required',
    //         'user7' => 'required',
    //         'user8' => 'required',
    //         'tipolead' => 'required',
    //         'fechacita' => 'required',
    //         'horacita' => 'required'
    //     ]);
    //     $data = $request;
    //     //return $data;$data['ContactID']
    //     Mail::to("inboxleads@zeekrinterlomas.com")->cc("inboxleads@zeekrinterlomas.com")->bcc(['jose.hernandez@grupolecumberri.com','gustavo.perez@zeekrinterlomas.com'])->send(new contactoCorreo($data));
    //     $response = $this->apiService->sendContactData($request->all(), "prueba_de_manejo", $data['firstName'], $data['vehiculo_interes'],$data['fechacita'], $data['horacita']." hrs");
    //     return response()->json($response);

    // }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('prueba-de-manejo.index');
    }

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
