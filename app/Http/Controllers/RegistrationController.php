<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Workshop;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/workshops/{id}/register",
     *     summary="Inscription à un atelier",
     *     tags={"Inscriptions"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=201, description="Inscription confirmée"),
     *     @OA\Response(response=400, description="Places épuisées ou déjà inscrit"),
     *     @OA\Response(response=404, description="Atelier non trouvé")
     * )
     */
    public function store(Request $request, $id)
    {
        $user = $request->user();
        $workshop = Workshop::findOrFail($id);

        // Vérification : déjà inscrit ?
        if ($user->registrations()->where('workshop_id', $id)->exists()) {
            return response()->json([
                'message' => 'Vous êtes déjà inscrit à cet atelier.'
            ], 400);
        }

        // Vérification côté serveur : places dispo ?
        $confirmedCount = $workshop->registrations()->where('status', 'confirmé')->count();
        if ($confirmedCount >= $workshop->max_participants) {
            return response()->json([
                'message' => 'Cet atelier est complet.'
            ], 400);
        }

        // Création de l'inscription (transaction pour intégrité)
        DB::transaction(function () use ($user, $workshop) {
            Registration::create([
                'user_id' => $user->id,
                'workshop_id' => $workshop->id,
                'status' => 'confirmé',
            ]);
        });

        return response()->json([
            'message' => 'Inscription confirmée !',
            'workshop' => $workshop->only('title', 'date', 'location'),
        ], 201);
    }
}