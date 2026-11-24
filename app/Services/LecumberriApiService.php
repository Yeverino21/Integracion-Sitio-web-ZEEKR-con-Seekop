<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class LecumberriApiService
{
    protected $baseUrl;

    public function __construct()
    {
        $this->baseUrl = 'https://apps.grupolecumberri.com/wsRespond/api/contact';
    }

    public function sendContactData(array $data, $plantilla, $personalizado1 = null, $personalizado2 = null, $personalizado3 = null,$personalizado4 = null, $personalizado5 = null, $personalizado6 = null, $personalizado7 = null, $personalizado8 = null, $personalizado9 = null, $personalizado10 = null, $personalizado11 = null, $personalizado12 = null, $personalizado13 = null, $personalizado14 = null, $personalizado15 = null, $personalizado16 = null, $personalizado17 = null, $personalizado18 = null, $personalizado19 = null, $personalizado20 = null)
    {
        // Generar JSON con la función createJson()
        $numericos = [
            "1" => $personalizado1 ?? '',
            "2" => $personalizado2 ?? '',
            "3" => $personalizado3 ?? '',
            "4" => $personalizado4 ?? '',
            "5" => $personalizado5 ?? '',
            "6" => $personalizado6 ?? '',
            "7" => $personalizado7 ?? '',
            "8" => $personalizado8 ?? '',
            "9" => $personalizado9 ?? '',
            "10" => $personalizado10 ?? '',
            "11" => $personalizado11 ?? '',
            "12" => $personalizado12 ?? '',
            "13" => $personalizado13 ?? '',
            "14" => $personalizado14 ?? '',
            "15" => $personalizado15 ?? '',
            "16" => $personalizado16 ?? '',
            "17" => $personalizado17 ?? '',
            "18" => $personalizado18 ?? '',
            "19" => $personalizado19 ?? '',
            "20" => $personalizado20 ?? '',
            "ContactID" => $data['ContactID'] ?? '',
            "plantilla" => $plantilla ?? '',
            "imagen" => $data['imagen'] ?? '',
            "video" => $data['video'] ?? '',
            "telefono_origen" => "5215652042441" ?? '',
            "telefono" => '52' . $data['P_telefono'] ?? '',
            "firstName" => $data['firstName'] ?? '',
            "lastName" => $data['lastName'] ?? '',
            "email" => $data['email'] ?? '',
            "userassign" => "449715" ?? '',
            "channel" => "485416" ?? '',
            "token" => "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6MjQ3NjgsInNwYWNlSWQiOjM5MzMzOSwib3JnSWQiOjIwMzUxNywidHlwZSI6ImFwaSIsImlhdCI6MTc3NDk3MDYwNX0.whcdIyltRwWhpnQ_u9yESm_Wp58tvFwRl0caSit-DhM" ?? '',
                       
        ];

        // Filtrar valores vacíos
        $jsonData = array_filter($numericos, fn($value) => !empty($value));
        //return $jsonData;
        // Enviar datos a la API con Laravel HTTP Client
        $response = Http::post($this->baseUrl, $jsonData);

        // Manejar respuesta
        if ($response->successful()) {
            $data = $response->json();
            $status = $response->status();
            if($status == 200){
                while($response->status() == 404){
                    $response = Http::post($this->baseUrl, $jsonData);
                    if ($response->successful()) {
                        $data = $response->json();
                        $status = $response->status();
                    }
                }
                return $response->json();
            }
        } else {
            return [
                'error' => true,
                'status' => $response->status(),
                'message' => $response->body(),
            ];
        }
    }
    
    // Token de la API de respond.io (RESPOND_TOKEN en .env)
    public function token()
    {
        return config('services.respond.zeekr.token');
    }

    // Envía el JSON tal cual: Http::post() renumera las llaves "1", "2"... a 0, 1...
    public function iniciarConversacion(array $data, $plantilla, array $variables = [])
    {
        $jsonData = $this->createJson($data, $plantilla, ...$variables);
        
        $response = Http::timeout(15)
            ->withBody(json_encode($jsonData, JSON_UNESCAPED_UNICODE), 'application/json')
            ->post($this->baseUrl);

        if ($response->successful()) {
            return $response->json() ?? ['status' => $response->status()];
        }

        return [
            'error' => true,
            'status' => $response->status(),
            'message' => $response->body(),
        ];
    }
    
    private function createJson(array $data, $plantilla, $personalizado1 = null, $personalizado2 = null, $personalizado3 = null,$personalizado4 = null, $personalizado5 = null, $personalizado6 = null, $personalizado7 = null, $personalizado8 = null, $personalizado9 = null, $personalizado10 = null, $personalizado11 = null, $personalizado12 = null, $personalizado13 = null, $personalizado14 = null, $personalizado15 = null, $personalizado16 = null, $personalizado17 = null, $personalizado18 = null, $personalizado19 = null, $personalizado20 = null)
    {
        // Asignar valores personalizados y filtrar los vacíos
        //return $data;
        // Crear el array con los datos a enviar
        $numericos = [
            "1" => $personalizado1 ?? '',
            "2" => $personalizado2 ?? '',
            "3" => $personalizado3 ?? '',
            "4" => $personalizado4 ?? '',
            "5" => $personalizado5 ?? '',
            "6" => $personalizado6 ?? '',
            "7" => $personalizado7 ?? '',
            "8" => $personalizado8 ?? '',
            "9" => $personalizado9 ?? '',
            "10" => $personalizado10 ?? '',
            "11" => $personalizado11 ?? '',
            "12" => $personalizado12 ?? '',
            "13" => $personalizado13 ?? '',
            "14" => $personalizado14 ?? '',
            "15" => $personalizado15 ?? '',
            "16" => $personalizado16 ?? '',
            "17" => $personalizado17 ?? '',
            "18" => $personalizado18 ?? '',
            "19" => $personalizado19 ?? '',
            "20" => $personalizado20 ?? '',
            "ContactID" => $data['ContactID'] ?? '',
            "plantilla" => $plantilla ?? '',
            "imagen" => $data['imagen'] ?? '',
            "video" => $data['video'] ?? '',
            "telefono_origen" => "5215652042441" ?? '',
            "telefono" => '52' . $data['P_telefono'] ?? '',
            "firstName" => $data['firstName'] ?? '',
            "lastName" => $data['lastName'] ?? '',
            "email" => $data['email'] ?? '',
            "userassign" => "449715" ?? '',
            "channel" => "485416" ?? '',
            "token" => "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6MjQ3NjgsInNwYWNlSWQiOjM5MzMzOSwib3JnSWQiOjIwMzUxNywidHlwZSI6ImFwaSIsImlhdCI6MTc3NDk3MDYwNX0.whcdIyltRwWhpnQ_u9yESm_Wp58tvFwRl0caSit-DhM" ?? '',
        ];

        // Filtrar valores vacíos
        return array_filter($numericos, fn($value) => !empty($value));
    }
}
