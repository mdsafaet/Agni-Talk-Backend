<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CallingRate;
use Illuminate\Http\JsonResponse;

class CallingRateController extends Controller
{
    public function index(): JsonResponse
    {
        $rates = CallingRate::query()
            ->select([
                'id',
                'country',
                'prefix',
                'rate_per_minute',
                'pulse',
            ])
            ->orderBy('country')
            ->orderBy('id')
            ->get();

        return response()->json([
            'data' => $rates,
        ]);
    }
}
