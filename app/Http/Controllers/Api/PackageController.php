<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\JsonResponse;

class PackageController extends Controller
{
    public function index(): JsonResponse
    {
        $packages = Package::query()
            ->select([
                'id',
                'name',
                'price',
                'minutes',
                'validity_days',
            ])
            ->orderBy('price')
            ->orderBy('id')
            ->get();

        return response()->json([
            'data' => $packages,
        ]);
    }
}