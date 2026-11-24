<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiNewsletter 
{
    private string $baseUrl = 'https://www.adpdev.com/cs/api/hook/nueva-carta/5dd3e474f6e08e3316ce5e3bc36c666e';
      public function enviarCarta(array $data): array
    {
        
        // Payload base obligatorio
        $payload = [
            "token_agencia" => "vv0ftm7mzhnesn1flsnd4qghn5f4v9nya653vnva5uo9n87sjh",
            "email" => $data['email'] ?? '',
            "name" => $data['name'] ?? ' ',
            "lastname" => $data['lastname'] ?? ' ',            
            "promo" => $data['promo'] ?? 'all',
            "modelo" => $data['modelo'] ?? '',
            "variables" => [
                "MODELO_VERSION" => $data['variables']['MODELO_VERSION'] ?? '',
                "MODELO" => $data['variables']['MODELO'] ?? '',
                "VIN" => $data['variables']['VIN'] ?? '',
                "YEAR" => $data['variables']['YEAR'] ?? '',
                "DOB" => $data['variables']['DOB'] ?? '',
            ]
        ];
        
        // Consumir API
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl, $payload);

        if ($response->successful()) {
            return $response->json(); // Devuelve array con respuesta
        }

        return [
            'success' => false,
            'status' => $response->status(),
            'error' => $response->body(),
        ];
    }
}