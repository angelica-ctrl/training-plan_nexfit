<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Http\Request;

class StaffDashboardController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('user', 'trainer')->latest('session_date')->get();
        $members = User::with('profile')->where('profile_completed', true)->latest()->get();
        $trainers = Trainer::withCount([
            'bookings as upcoming_bookings_count' => function ($q) {
                $q->where('session_date', '>=', now()->toDateString())
                    ->where('status', '!=', 'cancelled');
            },
        ])->orderBy('id')->get();

        $stats = [
            'total_bookings' => $bookings->count(),
            'confirmed_bookings' => $bookings->where('status', 'confirmed')->count(),
            'total_members' => $members->count(),
            'total_trainers' => $trainers->count(),
        ];

        return view('staff.dashboard', compact('bookings', 'members', 'trainers', 'stats'));
    }

    public function markConducted(Request $request, Booking $booking)
    {
        $booking->update(['status' => 'conducted']);

        return back()->with('success', 'Session marked as conducted. The post-training plan is now unlocked for this member.');
    }

    public function destroyBooking(Request $request, Booking $booking)
    {
        $booking->delete();

        return back()->with('success', 'Booking deleted.');
    }
}
