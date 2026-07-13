<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use App\Models\User;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $user = $this->currentUser($request);

        if (! $user || ! $user->profile) {
            return view('booking.create', ['user' => null, 'trainers' => collect()]);
        }

        $trainers = Trainer::orderBy('id')->get();

        return view('booking.create', compact('user', 'trainers'));
    }

    public function store(Request $request)
    {
        $user = $this->currentUser($request);

        if (! $user || ! $user->profile) {
            return redirect()->route('profile.create')
                ->with('error', 'Please complete your profile before booking a session.');
        }

        $data = $request->validate([
            'trainer_id' => ['required', 'exists:trainers,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', 'in:09:00,10:15,17:00'],
            'session_notes' => ['nullable', 'string'],
            'agree_terms' => ['accepted'],
        ]);

        $booking = $user->bookings()->create([
            'booking_reference' => 'FIT-'.now()->format('YmdHis').'-'.random_int(1000, 9999),
            'trainer_id' => $data['trainer_id'],
            'session_date' => $data['booking_date'],
            'time_slot' => $data['booking_time'],
            'session_type' => 'personal-training',
            'session_notes' => $data['session_notes'] ?? null,
            'status' => 'confirmed',
        ]);

        return redirect()
            ->route('booking.confirmation', $booking)
            ->with('success', 'Your session has been successfully booked.');
    }

    public function confirmation(Request $request, \App\Models\Booking $booking)
    {
        $booking->load('trainer', 'user');

        return view('booking.confirmation', compact('booking'));
    }

    private function currentUser(Request $request): ?User
    {
        $userId = $request->session()->get('nexfit_user_id');

        return $userId ? User::with('profile')->find($userId) : null;
    }
}
