<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Mail\ReservationStatusUpdated;
use App\Models\Reservation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    public function __construct(
        private readonly AvailabilityService $availability,
    ) {}

    /**
     * @param  array{customer_name: string, phone: string, email?: string|null, reservation_date: string, reservation_time: string, guests_count: int}  $data
     */
    public function create(array $data): Reservation
    {
        $check = $this->availability->isBookable(
            $data['reservation_date'],
            $data['reservation_time'],
            $data['guests_count'],
        );

        if (! $check['available']) {
            throw ValidationException::withMessages([
                'reservation_time' => [$check['message']],
            ]);
        }

        $data['reservation_time'] = strlen($data['reservation_time']) === 5
            ? $data['reservation_time'].':00'
            : $data['reservation_time'];

        return Reservation::query()->create([
            ...$data,
            'status' => ReservationStatus::Pending,
        ]);
    }

    public function updateStatus(Reservation $reservation, ReservationStatus $status): Reservation
    {
        $previous = $reservation->status;
        $reservation->update(['status' => $status]);
        $reservation->refresh();

        if ($previous !== $status && $reservation->email) {
            Mail::to($reservation->email)->send(
                new ReservationStatusUpdated($reservation, $previous)
            );
        }

        return $reservation;
    }
}
