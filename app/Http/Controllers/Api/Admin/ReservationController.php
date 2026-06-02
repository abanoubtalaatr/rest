<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateReservationStatusRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        private readonly ReservationService $reservations,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['sometimes', 'date'],
            'status' => ['sometimes', 'string'],
        ]);

        $query = Reservation::query()->orderBy('reservation_date')->orderBy('reservation_time');

        if (! empty($validated['date'])) {
            $query->forDate($validated['date']);
        }

        if (! empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        return response()->json([
            'data' => ReservationResource::collection($query->get()),
        ]);
    }

    public function today(): JsonResponse
    {
        $reservations = Reservation::query()
            ->today()
            ->orderBy('reservation_time')
            ->get();

        return response()->json([
            'date' => now()->toDateString(),
            'data' => ReservationResource::collection($reservations),
        ]);
    }

    public function updateStatus(
        UpdateReservationStatusRequest $request,
        Reservation $reservation,
    ): JsonResponse {
        $status = ReservationStatus::from($request->validated('status'));
        $updated = $this->reservations->updateStatus($reservation, $status);

        return response()->json([
            'message' => 'تم تحديث حالة الحجز.',
            'data' => new ReservationResource($updated),
        ]);
    }
}
