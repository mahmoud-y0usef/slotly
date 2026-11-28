<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            if (hash_equals((string) config('app.admin_pin'), (string) $request->input('pin'))) {
                $request->session()->put('admin', true);

                return redirect()->route('admin');
            }

            return back()->withErrors(['pin' => 'Wrong PIN.']);
        }

        return view('admin-login');
    }

    public function index()
    {
        $bookings = Booking::with('service')
            ->where('starts_at', '>=', now()->startOfDay())
            ->orderBy('starts_at')
            ->get()
            ->groupBy(fn ($b) => $b->starts_at->toDateString());

        return view('admin', ['days' => $bookings]);
    }

    public function cancel(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);

        return back();
    }
}
