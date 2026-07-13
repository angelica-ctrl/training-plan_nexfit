@extends('layouts.app')

@section('title', 'Book a Session - NexFit')

@section('page-header')
    <h1>Book Your Session</h1>
    <p>Select your preferred trainer and time slot</p>
@endsection

@section('content')

@if (! $user)
    <div class="alert alert-warning">
        <strong>Complete Your Profile First</strong>
        <p>You need to complete your profile before booking. Your profile helps us provide better recommendations.</p>
        <a href="{{ route('profile.create') }}" class="btn btn-amber mt-2">Complete Profile</a>
    </div>
@else
    <form method="POST" action="{{ route('booking.store') }}" style="max-width: 700px; margin: 2rem auto;">
        @csrf

        <!-- Step 1: Trainer Selection -->
        <div class="card" style="margin-bottom: 2rem;">
            <div class="card-header">
                <h3 class="card-title">Step 1: Select Trainer</h3>
            </div>
            <div class="card-body">
                <div class="grid grid-1">
                    @foreach ($trainers as $trainer)
                        <label class="radio-item" style="display: flex; align-items: center; padding: 1rem; border: 2px solid var(--border-color); border-radius: 0.5rem; cursor: pointer;">
                            <input type="radio" name="trainer_id" value="{{ $trainer->id }}" required
                                   style="width: 20px; height: 20px; cursor: pointer;"
                                   @checked(old('trainer_id') == $trainer->id)>
                            <div style="margin-left: 1rem; flex: 1;">
                                <div style="font-weight: 700; font-size: 1.1rem;">{{ $trainer->name }}</div>
                                <div style="color: var(--text-light); font-size: 0.9rem;">{{ $trainer->specialization }}</div>
                                <div style="color: var(--text-light); font-size: 0.85rem;">{{ $trainer->rating }}/5 &middot; {{ $trainer->total_clients }} clients</div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Step 2: Date & Time -->
        <div class="card" style="margin-bottom: 2rem;">
            <div class="card-header">
                <h3 class="card-title">Step 2: Select Date & Time</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="bookingDate">Preferred Date *</label>
                    <input type="date" id="bookingDate" name="booking_date" required
                           min="{{ now()->toDateString() }}" value="{{ old('booking_date') }}">
                    @error('booking_date') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Preferred Time Slot *</label>
                    <div class="radio-group">
                        @foreach (['09:00' => '9:00 AM - 10:00 AM', '10:15' => '10:15 AM - 11:15 AM', '17:00' => '5:00 PM - 6:00 PM'] as $value => $label)
                            <label class="radio-item">
                                <input type="radio" name="booking_time" value="{{ $value }}" required
                                       @checked(old('booking_time') === $value)> {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3: Session Details -->
        <div class="card" style="margin-bottom: 2rem;">
            <div class="card-header">
                <h3 class="card-title">Step 3: Session Details</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="sessionNotes">Any Special Notes? (Optional)</label>
                    <textarea id="sessionNotes" name="session_notes"
                              placeholder="e.g., focus on upper body, past injury to shoulder, etc.">{{ old('session_notes') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="checkbox-item">
                        <input type="checkbox" name="agree_terms" required> I agree to the terms and conditions
                    </label>
                </div>
            </div>
        </div>

        <div class="card-footer" style="justify-content: space-between;">
            <a href="{{ route('home') }}" class="btn btn-dark-custom">Back</a>
            <button type="submit" class="btn btn-amber btn-lg">Complete Booking</button>
        </div>
    </form>
@endif

@endsection
