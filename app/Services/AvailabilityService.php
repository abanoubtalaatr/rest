<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Models\Holiday;
use App\Models\Reservation;
use App\Models\RestaurantSetting;
use App\Models\WorkingHour;
use Carbon\Carbon;

class AvailabilityService
{
    public function isBookable(string $date, string $time, int $guestsCount): array
    {
        if ($this->isHoliday($date)) {
            return $this->unavailable('المطعم مغلق في هذا اليوم (إجازة رسمية).');
        }

        if (! $this->isWithinWorkingHours($date, $time)) {
            return $this->unavailable('الحجز غير متاح خارج أوقات العمل الرسمية.');
        }

        $remaining = $this->remainingCapacity($date, $time);

        if ($guestsCount > $remaining) {
            return $this->unavailable(
                $remaining > 0
                    ? "السعة المتبقية لهذه الساعة: {$remaining} أفراد فقط."
                    : 'اكتمل العدد المسموح به لهذه الساعة. يرجى اختيار وقت آخر.'
            );
        }

        return [
            'available' => true,
            'message' => 'الموعد متاح للحجز.',
            'remaining_capacity' => $remaining - $guestsCount,
        ];
    }

    public function remainingCapacity(string $date, string $time): int
    {
        $settings = RestaurantSetting::current();
        $booked = $this->bookedGuestsInHour($date, $time);

        return max(0, $settings->max_guests_per_hour - $booked);
    }

    public function bookedGuestsInHour(string $date, string $time): int
    {
        $hourStart = $this->hourStart($time);
        $hourEnd = $this->hourEnd($time);

        return (int) Reservation::query()
            ->forDate($date)
            ->where('status', '!=', ReservationStatus::Cancelled)
            ->whereBetween('reservation_time', [$hourStart, $hourEnd])
            ->sum('guests_count');
    }

    public function isHoliday(string $date): bool
    {
        return Holiday::query()->whereDate('date', $date)->exists();
    }

    public function isWithinWorkingHours(string $date, string $time): bool
    {
        $dayOfWeek = Carbon::parse($date)->dayOfWeek;
        $schedule = WorkingHour::query()->where('day_of_week', $dayOfWeek)->first();

        if (! $schedule || $schedule->is_closed || ! $schedule->open_time || ! $schedule->close_time) {
            return false;
        }

        $requested = Carbon::parse("{$date} {$time}");

        return $requested->between(
            Carbon::parse("{$date} {$schedule->open_time}"),
            Carbon::parse("{$date} {$schedule->close_time}")->subMinute()
        );
    }

    /**
     * @return list<array{time: string, available: bool, remaining_capacity: int}>
     */
    public function slotsForDate(string $date): array
    {
        $dayOfWeek = Carbon::parse($date)->dayOfWeek;
        $schedule = WorkingHour::query()->where('day_of_week', $dayOfWeek)->first();

        if ($this->isHoliday($date) || ! $schedule || $schedule->is_closed) {
            return [];
        }

        $open = Carbon::parse("{$date} {$schedule->open_time}");
        $close = Carbon::parse("{$date} {$schedule->close_time}");
        $slots = [];

        while ($open->lt($close)) {
            $time = $open->format('H:i');
            $remaining = $this->remainingCapacity($date, $time);
            $slots[] = [
                'time' => $time,
                'available' => $remaining > 0,
                'remaining_capacity' => $remaining,
            ];
            $open->addHour();
        }

        return $slots;
    }

    private function hourStart(string $time): string
    {
        return Carbon::parse($time)->startOfHour()->format('H:i:s');
    }

    private function hourEnd(string $time): string
    {
        return Carbon::parse($time)->endOfHour()->format('H:i:s');
    }

    /**
     * @return array{available: false, message: string}
     */
    private function unavailable(string $message): array
    {
        return [
            'available' => false,
            'message' => $message,
        ];
    }
}
