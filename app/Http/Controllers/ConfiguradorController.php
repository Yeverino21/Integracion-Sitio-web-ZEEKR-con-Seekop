<?php

namespace App\Http\Controllers;

use App\Mail\mailConfiguradores;
use App\Models\configuradores;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Services\LecumberriApiService;
use Illuminate\Support\Facades\DB;
class ConfiguradorController extends Controller
{
    protected $apiService;

    public function __construct(LecumberriApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $modelos = DB::table('modelos as m')
        //         ->join('versiones as v', function($join) {
        //             $join->on('v.idmodelo', '=', 'm.id')
        //                 ->whereRaw('v.orden = (SELECT MIN(orden) FROM versiones WHERE idmodelo = m.id)');
        //         })
        //         ->leftJoin('coloresinterior as ci', function($join) {
        //             $join->on('ci.modelo_id', '=', 'm.id')
        //                 ->whereRaw('ci.id = (SELECT MIN(id) FROM coloresinterior WHERE modelo_id = m.id)');
        //         })
        //         ->where('m.estatus', 1)
        //         ->select(
        //             'm.nombre',
        //             'm.id',
        //             'm.foto',
        //             'v.nombre as version_nombre',
        //             'v.id as version_id',
        //             'ci.id as color_int_id',
        //             'ci.imageUrl as color_imageUrl' // ajusta según tu campo real
        //         )
        //         ->get();

        // $modelos = DB::table('modelos as m')
        //             ->join('versiones as v', function($join) {
        //                 $join->on('v.idmodelo', '=', 'm.id')
        //                     ->whereRaw('v.orden = (SELECT MIN(orden) FROM versiones WHERE idmodelo = m.id)');
        //             })
        //             ->where('m.estatus', 1)
        //             ->select('m.nombre', 'm.id' ,'m.foto' , 'v.nombre as version_nombre', 'v.id as version_id')
        //             ->get();

        //return $modelos;
        //$modelos = DB::table('modelos')->where('estatus','=',1)->get();
        return view('configurador.index');
    }

    public function Getimagenescolor($idversion, $id_interior)
    {
        $imagenes = DB::table('imagenescolor')->where('idversion','=',$idversion)
                                                     ->where('id_interior','=', $id_interior)->orderBy('orden', 'asc')->get();
        return $imagenes;
    }

    public function sendConfigurador(Request $request)
    {
        $lead = new configuradores();
        $lead->firstName = $request->input("firstName");
        $lead->lastName = $request->input("lastName");
        $lead->P_telefono = $request->input("P_telefono");
        $lead->email = $request->input("email");
        //return $lead->recibir;
        if($request->input("Privacy") == "on"){
            $lead->Privacy = 1;
        }else{
            $lead->Privacy = 0;
        }
        $lead->modelo = $request->input("modelo");        
        $lead->version = $request->input("version");
        $lead->colorint = $request->input("colorint");
        $lead->colorext = $request->input("colorext");
        $lead->rines = $request->input("rines");
        $lead->connect = $request->input("connect");
        $lead->accesorios = $request->input("accesorios");
        $lead->cargador = $request->input("cargador");
        if($request->input("oferta_comercial_descrip2") == ""){
            $lead->oferta_comercial_descrip2 = " ";
        }else{
            $lead->oferta_comercial_descrip2 = $request->input("oferta_comercial_descrip2");
        }

        if($request->input("input_oferta") == ""){
            $lead->input_oferta = 0;
        }else{
            $lead->input_oferta = $request->input("input_oferta");
        }
        if($request->input("input_monto_auto") == ""){
            $lead->input_monto_auto = 0;
        }else{
            $lead->input_monto_auto = $request->input("input_monto_auto");
        }     
        if($request->input("oferta_comercial") == ""){
            $lead->oferta_comercial = 0;
        }else{
            $lead->oferta_comercial = 1;
        }        
        //return $lead;
        $lead->save();
        $lead = configuradores::all();

        //return $request;

        $tipolead = "";
        //$emailto[] = "jose.hernandez@grupolecumberri.com";
        $cc[] = "inboxleads@zeekrinterlomas.com";

        if ($request->input("tipo") == 1) {
            $tipolead = "Agenda prueba de Manejo";
            //$emailto[] ="alizardi@solucionessobreruedas.mx";
            $cc[] = "inboxleads@zeekrinterlomas.com";
        } else if ($request->input("tipo") == 2) {
            $tipolead = "Quiero un ZEEKR - Configurador";
            //$emailto[] ="alizardi@solucionessobreruedas.mx";
            $cc[] = "inboxleads@zeekrinterlomas.com";
        } else if ($request->input("tipo") == 3) {
            $tipolead = "Cotiza tu ZEEKR - Simulador de Crédito";
            //$emailto[] ="cservicios@solucionessobreruedas.mx";
            $cc[] = "inboxleads@zeekrinterlomas.com";
        } else if ($request->input("tipo") == 4) {
            $tipolead = "Contactar a servicio";
            //$emailto[] ="apina@solucionessobreruedas.mx";
            //$emailto[] ="aochoa@solucionessobreruedas.mx";
            $cc[] = "inboxleads@zeekrinterlomas.com";
        } 

        $data = $request->validate([
            'firstName' => 'required',
            'lastName' => 'required',
            'P_telefono' => 'required',
            'email' => 'required',
            'Privacy' => 'required',
            'modelo' => 'required',
            'version' => 'required',
            'colorint' => 'required',
            'colorext' => 'required',
            'rines' => 'required',
            'connect' => 'required',
            'accesorios' => 'required',
            'cargador' => 'required'
        ]);
        $data = $request;
        //return $data;
        Mail::to($request->input("email"))->cc($cc)->bcc(['jose.hernandez@grupolecumberri.com'])->send(new mailConfiguradores($data));
        //return response()->json(['success' => true, 'message' => 'Lead enviado correctamente']);
        $personalizado10 = $data['oferta_comercial'] == true ? "Oferta: " . $data['oferta_comercial_descrip2'] . ". Monto Unidad: " . "$" .number_format($data['input_monto_auto'], 2, '.', ',')  : "Monto Unidad:" . "$" .number_format($data['input_monto_auto'], 2, '.', ',');
        //return $personalizado10;
        $response = $this->apiService->sendContactData($request->all(), "configurador", 
        $data['firstName'], 
        $data['modelo'], 
        $data['version'], 
        $data['colorext'], 
        $data['colorint'],
        $data['rines'],
        $data['connect'],
        $data['cargador'],
        $data['accesorios'], 
        $personalizado10);
        return response()->json($response);
    }

    public function calculadora()
    {
        $modelos = DB::table('modelos_calculadora')->where('estatus', 1)->get();
        return view('configurador.calculadora', compact('modelos'));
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
