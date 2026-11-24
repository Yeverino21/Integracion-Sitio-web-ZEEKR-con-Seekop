<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PruebaManejoController;
use App\Http\Controllers\SimuladorController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\ConfiguradorController;
use App\Http\Controllers\YoutubeController;
use App\Models\Articulo;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//  Route::get('/test-postmark', function () {

//      try {

//          Mail::raw(
//              'Prueba de envío SMTP desde Laravel utilizando Postmark.',
//              function ($message) {

//                  $message->to('jose.hernandez@grupolecumberri.com')
//                          ->subject('Prueba Postmark Laravel');
//              }
//          );

//          return response()->json([
//              'success' => true,
//              'message' => 'Laravel aceptó el envío.'
//          ]);

//      } catch (\Throwable $e) {

//          return response()->json([
//              'success' => false,
//              'error' => get_class($e),
//              'message' => $e->getMessage(),
//              'file' => $e->getFile(),
//              'line' => $e->getLine()
//          ], 500);
//      }
//  });

//   Route::get('/test-mail-config', function () {
//       return response()->json([
//           'mailer' => config('services.respond.zeekr'),
//           'host' => config('mail.mailers.smtp.host'),
//           'port' => config('mail.mailers.smtp.port'),
//           'encryption' => config('mail.mailers.smtp.encryption'),
//           'username' => config('mail.mailers.smtp.username'),
//           'from' => config('mail.from.address'),
//           'token_1' =>config('services.respond.zeekr.token')
//       ]);
//   });

Route::group(['namespace' => 'App\Http\Controllers'], function () {
    Route::get('/', 'HomeController@index')->name('home');
});


Route::group(['namespace' => 'App\Http\Controllers'], function () {
    Route::get('/Modelos/Zeekr-001', 'ModelosController@Model_001')->name('Modelos.Zeekr-001');
    Route::get('/Modelos/Zeekr-X', 'ModelosController@Model_X')->name('Modelos.Zeekr-X');
    Route::get('/Modelos/Zeekr-7X', 'ModelosController@Model_7X')->name('Modelos.Zeekr-7X');
});

Route::group(['namespace' => 'App\Http\Controllers'], function () {
    Route::get('/Servicio', 'ServicioController@index')->name('servicio.index');
});

Route::group(['namespace' => 'App\Http\Controllers'], function () {
    Route::get('/Nosotros', 'NosotrosController@index')->name('nosotros.index');
});

Route::group(['namespace' => 'App\Http\Controllers'], function () {
    Route::get('/Aviso-de-privacidad', 'AvisoPrivacidadController@index')->name('aviso-de-privacidad.index');
});

Route::group(['namespace' => 'App\Http\Controllers'], function () {
    Route::get('/por-que-elegir-zeekr', 'NoticiasController@elegir_zeekr')->name('noticias.por-que-elegir-zeekr');

    Route::get('/por-que-elegir-zeekr/{slug}', function($slug){
        //dd($slug);
         $articulo = Articulo::with(['subsecciones.elementos'])->where('slug', $slug)->firstOrFail();

        //return $articulo;
        return view('noticias.show',compact('articulo'));
    })->name('noticias.show');

    Route::get('/noticias', 'NoticiasController@index')->name('noticias.index');
    Route::get('/noticias/{slug}', function($slug){
        $noticia = DB::table('noticias')->where('slug','=',$slug)->get();
        return view('noticias.detalles',compact('noticia'));
    })->name('noticias.detalles');
});

Route::group(['namespace' => 'App\Http\Controllers'], function () {
    Route::get('/prueba-de-manejo', 'PruebaManejoController@index')->name('prueba-de-manejo.index');
});

Route::group(['namespace' => 'App\Http\Controllers'], function () {
    Route::get('/contacto', 'ContactoController@index')->name('contacto.index');
});

Route::group(['namespace' => 'App\Http\Controllers'], function () {
    Route::get('/simulador-credito', 'SimuladorController@index')->name('simulador.index');
});

Route::group(['namespace' => 'App\Http\Controllers'], function () {
    Route::get('/configurador-zeekr', 'ConfiguradorController@index')->name('configurador.index');
    Route::get('/calculadora', 'ConfiguradorController@calculadora')->name('configurador.calculadora');
});

Route::group(['namespace' => 'App\Http\Controllers'], function () {
    Route::get('/youtube', 'YoutubeController@index')->name('youtube.index');
});


Route::group(['namespace' => 'App\Http\Controllers'], function () {
    Route::get('/promociones', 'PromocionesController@index')->name('promociones.index');
});

Route::post('/send-contact', [PruebaManejoController::class, 'sendContact']);
Route::post('/form-contact', [ContactoController::class, 'sendContact']);
Route::post('/send-simulador', [SimuladorController::class, 'sendContact']);
Route::post('/send-configurador', [ConfiguradorController::class, 'sendConfigurador']);
Route::post('/enviar', [HomeController::class, 'enviar'])->name('enviar');
Route::post('/send-youtube', [YoutubeController::class, 'sendContact'])->middleware('throttle:5,1');
