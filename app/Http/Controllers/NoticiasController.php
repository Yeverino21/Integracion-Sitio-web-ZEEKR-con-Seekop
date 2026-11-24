<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NoticiasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $noticias = DB::table('noticias')->where('status','=', 1)->orderBy('fecha', 'desc')
                                              ->get();
        return view('noticias.index',compact('noticias'));
    }

    public function elegir_zeekr()
    {
        $articulos = DB::table('articulos')->where('status','=', 'publicado')
                                              ->get();
        //return $articulos;
        return view('noticias.por-que-elegir-zeekr', compact('articulos'));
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
