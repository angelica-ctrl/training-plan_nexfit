@extends('layouts.app')

@section('title', 'Booking Confirmed - NexFit')

@section('page-header')
    <h1>Booking Confirmed</h1>
    <p>We can't wait to see you</p>
@endsection

@section('content')

<div class="alert alert-success">
    <strong>Booking Confirmed!</strong>
</div>

<div class="card" style="max-width: 700px; margin: 2rem auto;">
    <div class="card-header">
        <h3 class="card-title">Your Booking Details</h3>
    </div>
    <div class="card-body">
        <div style="line-height: 2;">
            <div><strong>Booking Reference:</strong> <span style="color: var(--primary-color); font-weight: 700;">{{ $booking->booking_reference }}</span></div>
            <div><strong>Trainer:</strong> {{ $booking->trainer->name }} ({{ $booking->trainer->specialization }})</div>
            <div><strong>Date:</strong> {{ $booking->session_date->format('l, F j, Y') }}</div>
            <div><strong>Time:</strong> {{ $booking->time_slot }}</div>
            <div><strong>Your Name:</strong> {{ $booking->user->name }}</div>
            <div><strong>Email:</strong> {{ $booking->user->email }}</div>
            @if ($booking->session_notes)
                <div><strong>Notes:</strong> {{ $booking->session_notes }}</div>
            @endif
            <div style="margin-top: 1.5rem; padding: 1rem; background: var(--light-bg); border-radius: 0.5rem;">
                <p style="color: var(--text-light); font-size: 0.9rem;">A confirmation email has been sent to {{ $booking->user->email }}</p>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <a href="{{ route('home') }}" class="btn btn-amber">Back to Home</a>
        <a href="{{ route('training-plan.show') }}" class="btn btn-dark-custom">View Training Plan</a>
    </div>
</div>

@endsection

@push('scripts')
<script>
    Swal.fire({
        icon: 'success',
        title: 'Booking Confirmed!',
        text: 'Your session has been successfully booked.',
        timer: 3000,
        timerProgressBar: true,
        showConfirmButton: false,
        customClass: { popup: 'swal-nexfit' }
    });
</script>
@endpush
