<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\RestaurantResource;
use App\Models\RestaurantSetting;
use App\Models\WorkingHour;
use Illuminate\Http\JsonResponse;

class RestaurantController extends Controller
{
    public function show(): JsonResponse
    {
        $workingHours = WorkingHour::query()
            ->orderBy('day_of_week')
            ->get()
            ->map(fn (WorkingHour $hour) => [
                'day_of_week' => $hour->day_of_week,
                'open_time' => $hour->open_time ? substr((string) $hour->open_time, 0, 5) : null,
                'close_time' => $hour->close_time ? substr((string) $hour->close_time, 0, 5) : null,
                'is_closed' => $hour->is_closed,
            ]);

        return response()->json([
            'data' => array_merge(
                (new RestaurantResource(RestaurantSetting::current()))->resolve(),
                ['working_hours' => $workingHours],
            ),
        ]);
    }
}
