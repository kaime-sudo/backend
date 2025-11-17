<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/resources",
     *     summary="Liste des ressources pédagogiques",
     *     tags={"Ressources"},
     *     @OA\Parameter(
     *         name="lang",
     *         in="query",
     *         description="Filtre par langue (fr/en)",
     *         @OA\Schema(type="string", default="fr")
     *     ),
     *     @OA\Response(response=200, description="Liste des ressources publiques")
     * )
     */
    public function index(Request $request)
    {
        $lang = $request->query('lang', 'fr');

        $resources = Resource::public()
            ->byLanguage($lang)
            ->select('id', 'title', 'file_url', 'type', 'language')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($resources);
    }
}