<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Workshop;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/workshops",
     *     summary="Liste publique des ateliers",
     *     tags={"Ateliers"},
     *     @OA\Response(response=200, description="Liste des ateliers publics")
     * )
     */
    public function index()
    {
        $workshops = Workshop::public()
            ->where('date', '>', now())
            ->orderBy('date', 'asc')
            ->get(['id', 'title', 'date', 'location', 'max_participants']);

        return response()->json($workshops);
    }

    /**
     * @OA\Get(
     *     path="/api/admin/workshops",
     *     summary="Liste complète des ateliers (admin)",
     *     tags={"Admin"},
     *     security={{"sanctum": {}}},
     *     @OA\Response(response=200, description="Liste complète"),
     *     @OA\Response(response=403, description="Accès refusé")
     * )
     */
    public function adminIndex(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $workshops = Workshop::withCount([
            'registrations as confirmed_count' => fn ($q) => $q->where('status', 'confirmé')
        ])
        ->orderBy('date', 'desc')
        ->get();

        return response()->json($workshops);
    }
}