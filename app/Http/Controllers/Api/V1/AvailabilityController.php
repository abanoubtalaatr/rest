<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\AvailabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function __construct(
        private readonly AvailabilityService $availability,
    ) {}

    public function check(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'time' => ['required', 'date_format:H:i'],
            'guests_count' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $guests = (int) ($validated['guests_count'] ?? 1);
        $result = $this->availability->isBookable(
            $validated['date'],
            $validated['time'],
            $guests,
        );

        return response()->json(['data' => $result]);
    }

    public function slots(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
        ]);

        return response()->json([
            'data' => $this->availability->slotsForDate($validated['date']),
        ]);
    }
}
