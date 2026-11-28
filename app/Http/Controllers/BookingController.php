<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Services\Scheduler;
use App\Services\SlotUnavailable;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request, Scheduler $scheduler)
    {
        $services = Service::orderBy('id')->get();
        $service = $services->firstWhere('id', (int) $request->query('service')) ?? $services->first();
        $day = $this->parseDay($request->query('date'));
        $slots = $service ? $scheduler->freeSlots($service, $day) : collect();

        return view('book', [
            'services' => $services,
            'service' => $service,
            'day' => $day,
            'slots' => $slots,
            'open' => $scheduler->isOpen($day),
        ]);
    }

    public function store(Request $request, Scheduler $scheduler)
    {
        $data = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'customer_name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'regex:/^[0-9+\s-]{7,20}$/'],
            'starts_at' => ['required', 'date'],
        ]);

        try {
            $booking = $scheduler->book(
                Service::findOrFail($data['service_id']),
                $data['customer_name'],
                $data['phone'],
                CarbonImmutable::parse($data['starts_at']),
            );
        } catch (SlotUnavailable $e) {
            return back()->withInput()->withErrors(['starts_at' => $e->getMessage()]);
        }

        return redirect()->route('confirmation', $booking);
    }

    public function confirmation(Booking $booking)
    {
        return view('confirmation', ['booking' => $booking->load('service')]);
    }

    private function parseDay(?string $value): CarbonImmutable
    {
        try {
            $day = $value ? CarbonImmutable::parse($value)->startOfDay() : CarbonImmutable::today();
        } catch (\Throwable) {
            $day = CarbonImmutable::today();
        }

        return $day->lt(CarbonImmutable::today()) ? CarbonImmutable::today() : $day;
    }
}
