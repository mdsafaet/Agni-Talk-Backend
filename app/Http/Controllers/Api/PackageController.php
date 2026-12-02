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
                'name_bn',
                'price',
                'minutes',
                'bonus_minutes',
                'validity_days',
                'description',
                'description_bn',
                'badge',
                'badge_bn',
                'is_highlighted',
            ])
            ->orderBy('price')
            ->orderBy('id')
            ->get();

        return response()->json([
            'data' => $packages,
        ]);
    }
}