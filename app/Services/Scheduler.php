<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Service;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Works out which start times are free for a service on a given day.
 * Shop hours: 10:00 to 20:00, closed on Fridays, slots every 30 minutes.
 */
class Scheduler
{
    public const OPEN_HOUR = 10;
    public const CLOSE_HOUR = 20;
    public const STEP_MINUTES = 30;
    public const CLOSED_DAY = CarbonImmutable::FRIDAY;

    public function isOpen(CarbonImmutable $day): bool
    {
        return $day->dayOfWeek !== self::CLOSED_DAY;
    }

    /** @return Collection<int, CarbonImmutable> */
    public function freeSlots(Service $service, CarbonImmutable $day, ?CarbonImmutable $now = null): Collection
    {
        $now ??= CarbonImmutable::now();
        if (! $this->isOpen($day)) {
            return collect();
        }

        $open = $day->setTime(self::OPEN_HOUR, 0);
        $close = $day->setTime(self::CLOSE_HOUR, 0);
        $busy = Booking::where('status', 'booked')
            ->where('starts_at', '<', $close)
            ->where('ends_at', '>', $open)
            ->get(['starts_at', 'ends_at']);

        $slots = collect();
        for ($t = $open; $t->addMinutes($service->minutes)->lte($close); $t = $t->addMinutes(self::STEP_MINUTES)) {
            $end = $t->addMinutes($service->minutes);
            if ($t->lte($now)) {
                continue;
            }
            $clash = $busy->contains(fn ($b) => $t->lt($b->ends_at) && $end->gt($b->starts_at));
            if (! $clash) {
                $slots->push($t);
            }
        }

        return $slots;
    }

    public function book(Service $service, string $name, string $phone, CarbonImmutable $start, ?CarbonImmutable $now = null): Booking
    {
        $free = $this->freeSlots($service, $start->startOfDay(), $now);
        if (! $free->contains(fn ($s) => $s->equalTo($start))) {
            throw new SlotUnavailable('That time is no longer available.');
        }

        return Booking::create([
            'service_id' => $service->id,
            'customer_name' => $name,
            'phone' => $phone,
            'starts_at' => $start,
            'ends_at' => $start->addMinutes($service->minutes),
        ]);
    }
}
