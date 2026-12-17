<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EquipmentResource;
use App\Models\Equipment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $equipments = Equipment::with('category')
            ->latest('id')
            ->get();

        return response()->json([
            'data' => EquipmentResource::collection($equipments)->resolve($request),
            'meta' => [
                'total' => $equipments->count(),
            ],
        ]);
    }
}
