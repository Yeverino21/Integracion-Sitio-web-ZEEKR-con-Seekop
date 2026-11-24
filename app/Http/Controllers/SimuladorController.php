<?php

namespace App\Http\Controllers;

use App\Mail\mailsimuladores;
use App\Models\simuladores;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Services\LecumberriApiService;
use App\Services\SeekopApiService;

class SimuladorController extends Controller
{
    protected $apiService;
    protected $seekopService;

    public function __construct(LecumberriApiService $apiService, SeekopApiService $seekopService)
    {
        $this->apiService = $apiService;
        $this->seekopService = $seekopService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('simulador.index');
    }

    public function sendContact(Request $request)
    {
        $lead = new simuladores();
        $lead->trato = $request->input("trato");
        $lead->firstName = $request->input("firstName");
        $lead->lastName = $request->input("lastName");
        $lead->P_telefono = $request->input("P_telefono");
        $lead->email = $request->input("email");
        $lead->tipo = $request->input("tipo");
        $lead->enganche1 = $request->input("enganche1");
        $lead->monto_enganche = $request->input("monto_enganche");
        $lead->plazos1 = $request->input("plazos1");
        $lead->preciounidad = $request->input("preciounidad");
        $lead->vehiculo_interes = $request->input("vehiculo_interes");
        $lead->selectedModel = $request->input("selectedModel");
        $lead->monto_mensualidad = $request->input("monto_mensualidad");        
        $lead->fecha = $request->input("fecha");
        if($request->input("recibir") == "on" || $request->has('recibir')){
            $lead->recibir  = 1;
        }else{
            $lead->recibir = 0;
        }
        //return $lead->recibir;
        if($request->input("Privacy") == "on"){
            $lead->Privacy = 1;
        }else{
            $lead->Privacy = 0;
        }
        $lead->user1 = $request->input("user1");        
        $lead->user2 = $request->input("user2");
        $lead->user3 = $request->input("user3");
        $lead->user4 = $request->input("user4");
        $lead->user5 = $request->input("user5");
        $lead->user6 = $request->input("user6");
        $lead->user7 = $request->input("user7");
        $lead->user8 = $request->input("user8");
        $lead->user9 = false;
        $lead->user10 = false;
        $lead->save();
        $idLead = $lead->id;
        $lead = simuladores::all();

        //return $request;

        $tipolead = "";
        //$emailto[] = "jose.hernandez@grupolecumberri.com";
        $cc[] = "inboxleads@zeekrinterlomas.com";

        if ($request->input("tipo") == 1) {
            $tipolead = "Agenda prueba de Manejo";
            //$emailto[] ="alizardi@solucionessobreruedas.mx";
            //$cc[] = "jocahego18@hotmail.com";
        } else if ($request->input("tipo") == 2) {
            $tipolead = "Quiero un ZEEKR - Configurador";
            //$emailto[] ="alizardi@solucionessobreruedas.mx";
            //$cc[] = "jocahego18@hotmail.com";
        } else if ($request->input("tipo") == 3) {
            $tipolead = "Cotiza tu ZEEKR - Simulador de Crédito";
            //$emailto[] ="cservicios@solucionessobreruedas.mx";
            //$cc[] = "jocahego18@hotmail.com";
        } else if ($request->input("tipo") == 4) {
            $tipolead = "Contactar a servicio";
            //$emailto[] ="apina@solucionessobreruedas.mx";
            //$emailto[] ="aochoa@solucionessobreruedas.mx";
            //$cc[] = "jocahego18@hotmail.com";
        } 

        $request->request->add(['tipolead' => $tipolead]);
        //return $request;
        $data = $request->validate([
            'trato' => 'required',
            'firstName' => 'required',
            'lastName' => 'required',
            'P_telefono' => 'required',
            'email' => 'required',
            'tipo' => 'required',
            'enganche1' => 'required',
            'monto_enganche' => 'required',
            'plazos1' => 'required',
            'preciounidad' => 'required',
            'vehiculo_interes' => 'required',
            'selectedModel' => 'required',
            'monto_mensualidad' => 'required',
            'fecha' => 'required',
            //'recibir' => 'required',
            'Privacy' => 'required',
            'user1' => 'required',
            'user2' => 'required',
            'user3' => 'required',
            'user4' => 'required',
            'user5' => 'required',
            'user6' => 'required',
            'user7' => 'required',
            'user8' => 'required',
            'user9' => 'required',
            'user10' => 'required',            
        ]);
        $data = $request;
        $motoCredito = $data->input("preciounidad") - $data->input("monto_enganche");
        Mail::to($request->input("email"))->cc($cc)->bcc(['jose.hernandez@grupolecumberri.com','gustavo.perez@zeekrinterlomas.com'])->send(new mailsimuladores($data));
        $response = $this->apiService->sendContactData($request->all(), "simulador_credito", 
        $data['firstName'], 
        $data['vehiculo_interes'], 
        $data['selectedModel'], 
        "$".number_format($data['monto_enganche'], 2, '.', ','), 
        $data['enganche1']. "% ",
        "$".number_format($motoCredito, 2, '.', ','), 
        $data['plazos1'], 
        "$".number_format($data['monto_mensualidad'], 2, '.', ','));

        // =====================================================
        // ENVIAR A SEEKOP (ADF/JSON)
        // =====================================================

        $origenMap = [
            1 => 'Prueba de manejo',
            2 => 'Configurador',
            3 => 'Simulador credito',
            4 => 'Contacto servicio',
        ];

        $this->seekopService->sendProspect([
            'id' => $idLead,
            'nombre' => $data['firstName'],
            'apellidos' => $data['lastName'],
            'email' => $data['email'],
            'telefono' => $data['P_telefono'],
            'modelo' => $data['vehiculo_interes'],
            'version' => $data['selectedModel'],
            'comentarios' => sprintf(
                'Simulador de credito: enganche %s%%, %s meses, mensualidad %s.',
                $data['enganche1'],
                $data['plazos1'],
                '$' . number_format($data['monto_mensualidad'], 2, '.', ',')
            ),
            'origen' => $origenMap[$request->input('tipo')] ?? 'Simulador credito',
        ]);

        return response()->json($response);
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
