<?php

namespace App\Http\Controllers;

use App\Models\LandingContacto;
use App\Models\LandingSuscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LandingController extends Controller
{
    /**
     * Procesa y guarda el mensaje de contacto.
     */
    public function contacto(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'message' => 'required|string|max:1000',
        ]);

        try {
            LandingContacto::create($data);
            return response()->json([
                'message' => 'Gracias por contactarnos, ' . $data['name'] . '. Hemos recibido tu mensaje.',
                'status' => 'success'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error al guardar contacto landing: ' . $e->getMessage());
            return response()->json(['message' => 'Error al procesar el mensaje.'], 500);
        }
    }

    /**
     * Procesa la suscripción al newsletter.
     */
    public function suscribirse(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|unique:landing_suscripciones,email',
        ]);

        try {
            LandingSuscripcion::create($data);
            return response()->json([
                'message' => 'Te has suscrito correctamente a nuestro boletín.',
                'status' => 'success'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error al guardar suscripcion landing: ' . $e->getMessage());
            return response()->json(['message' => 'Ya estás suscrito o hubo un error.'], 500);
        }
    }

    /**
     * Obtiene la lista de contactos (Para el Panel Admin)
     */
    public function getContactos()
    {
        return response()->json(LandingContacto::orderBy('created_at', 'desc')->get());
    }

    /**
     * Obtiene la lista de suscripciones (Para el Panel Admin)
     */
    public function getSuscripciones()
    {
        return response()->json(LandingSuscripcion::orderBy('created_at', 'desc')->get());
    }
}
