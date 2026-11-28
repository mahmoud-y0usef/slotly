<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Services\Scheduler;
use App\Services\SlotUnavailable;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function service(int $minutes = 30): Service
    {
        return Service::create(['name' => 'Cut', 'minutes' => $minutes, 'price' => 150]);
    }

    // 2026-12-01 is a Tuesday, 2026-12-04 is a Friday.
    private function day(string $d = '2026-12-01'): CarbonImmutable
    {
        return CarbonImmutable::parse($d);
    }

    private function now(): CarbonImmutable
    {
        return CarbonImmutable::parse('2026-11-30 09:00');
    }

    public function test_open_day_has_slots_from_ten_to_last_fit(): void
    {
        $slots = (new Scheduler)->freeSlots($this->service(30), $this->day(), $this->now());
        $this->assertSame('10:00', $slots->first()->format('H:i'));
        $this->assertSame('19:30', $slots->last()->format('H:i'));
        $this->assertCount(20, $slots);
    }

    public function test_long_service_cannot_start_too_late(): void
    {
        $slots = (new Scheduler)->freeSlots($this->service(60), $this->day(), $this->now());
        $this->assertSame('19:00', $slots->last()->format('H:i'));
    }

    public function test_closed_on_friday(): void
    {
        $this->assertCount(0, (new Scheduler)->freeSlots($this->service(), $this->day('2026-12-04'), $this->now()));
    }

    public function test_past_times_are_hidden(): void
    {
        $now = CarbonImmutable::parse('2026-12-01 12:10');
        $slots = (new Scheduler)->freeSlots($this->service(), $this->day(), $now);
        $this->assertSame('12:30', $slots->first()->format('H:i'));
    }

    public function test_booking_blocks_overlapping_slots(): void
    {
        $long = $this->service(60);
        $short = Service::create(['name' => 'Trim', 'minutes' => 30, 'price' => 100]);
        $s = new Scheduler;
        $s->book($long, 'Omar', '01001234567', $this->day()->setTime(11, 0), $this->now());
        $times = $s->freeSlots($short, $this->day(), $this->now())->map->format('H:i');
        $this->assertFalse($times->contains('11:00'));
        $this->assertFalse($times->contains('11:30'));
        $this->assertTrue($times->contains('10:30'));
        $this->assertTrue($times->contains('12:00'));
    }

    public function test_long_service_cannot_overlap_a_later_booking(): void
    {
        $long = $this->service(60);
        $s = new Scheduler;
        $s->book($this->service(30), 'Omar', '01001234567', $this->day()->setTime(11, 0), $this->now());
        $times = $s->freeSlots($long, $this->day(), $this->now())->map->format('H:i');
        $this->assertFalse($times->contains('10:30'));
        $this->assertTrue($times->contains('10:00'));
    }

    public function test_double_booking_is_rejected(): void
    {
        $svc = $this->service();
        $s = new Scheduler;
        $s->book($svc, 'A', '01001234567', $this->day()->setTime(10, 0), $this->now());
        $this->expectException(SlotUnavailable::class);
        $s->book($svc, 'B', '01007654321', $this->day()->setTime(10, 0), $this->now());
    }

    public function test_cancelled_booking_frees_the_slot(): void
    {
        $svc = $this->service();
        $s = new Scheduler;
        $b = $s->book($svc, 'A', '01001234567', $this->day()->setTime(10, 0), $this->now());
        $b->update(['status' => 'cancelled']);
        $this->assertTrue($s->freeSlots($svc, $this->day(), $this->now())->contains(fn ($t) => $t->format('H:i') === '10:00'));
    }

    public function test_booking_page_lists_services(): void
    {
        $this->service();
        $this->get('/')->assertOk()->assertSee('Cut')->assertSee('Book your chair');
    }

    public function test_can_book_through_the_form_and_see_confirmation(): void
    {
        $svc = $this->service();
        $start = CarbonImmutable::now()->next(CarbonImmutable::MONDAY)->setTime(14, 0);
        $resp = $this->post('/book', [
            'service_id' => $svc->id,
            'customer_name' => 'Youssef',
            'phone' => '01012345678',
            'starts_at' => $start->format('Y-m-d H:i'),
        ]);
        $booking = Booking::first();
        $resp->assertRedirect(route('confirmation', $booking));
        $this->get(route('confirmation', $booking))->assertOk()->assertSee('Youssef')->assertSee('14:00');
    }

    public function test_form_validates_input(): void
    {
        $svc = $this->service();
        $this->post('/book', ['service_id' => $svc->id, 'customer_name' => '', 'phone' => 'abc', 'starts_at' => ''])
            ->assertSessionHasErrors(['customer_name', 'phone', 'starts_at']);
        $this->assertSame(0, Booking::count());
    }

    public function test_admin_requires_pin(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->post('/admin/login', ['pin' => 'wrong'])->assertSessionHasErrors('pin');
        $this->post('/admin/login', ['pin' => config('app.admin_pin')])->assertRedirect(route('admin'));
        $this->get('/admin')->assertOk();
    }

    public function test_admin_can_cancel(): void
    {
        $svc = $this->service();
        $b = Booking::create(['service_id' => $svc->id, 'customer_name' => 'A', 'phone' => '01001234567', 'starts_at' => now()->addDay(), 'ends_at' => now()->addDay()->addMinutes(30)]);
        $this->withSession(['admin' => true])->post(route('admin.cancel', $b))->assertRedirect();
        $this->assertSame('cancelled', $b->fresh()->status);
    }
}
