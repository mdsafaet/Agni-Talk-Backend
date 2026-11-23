<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CampaignImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class CampaignImageController extends Controller
{
    public function show(): JsonResponse
    {
        $campaign = CampaignImage::query()->find(1);

        if (! $campaign?->image) {
            return response()->json([
                'data' => null,
            ]);
        }

        return response()->json([
            'data' => [
                'image_url' => Storage::disk('public')
                    ->url($campaign->image),

                'updated_at' => $campaign->updated_at?->toIso8601String(),
            ],
        ]);
    }
}