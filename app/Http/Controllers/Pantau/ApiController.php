<?php

namespace App\Http\Controllers\Pantau;

use App\Http\Controllers\Controller;
use App\Services\SupabaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    protected SupabaseService $supabase;

    public function __construct(SupabaseService $supabase)
    {
        $this->supabase = $supabase;
    }

    /**
     * API Filter Wilayah BA BUN (TKD Aceh) untuk AJAX Request
     */
    public function filterBunWilayah(Request $request): JsonResponse
    {
        $code = $request->query('code', 'ALL');
        $bunMasterData = $this->supabase->getBunRegionalData();

        $selected = $bunMasterData[$code] ?? $bunMasterData['ALL'];

        return response()->json([
            'status' => 'success',
            'code' => $code,
            'data' => $selected
        ]);
    }
}
