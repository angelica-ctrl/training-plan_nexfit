@extends('layouts.app')

@section('title', 'Staff Dashboard - NexFit')

@section('page-header')
    <h1>Staff Dashboard</h1>
    <p>Manage bookings, members, and trainers</p>
@endsection

@section('content')

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="font-size: 2rem; color: var(--primary-color); font-weight: 700;">{{ $stats['total_bookings'] }}</div>
            <div style="color: var(--text-light); font-size: 0.9rem;">Total Bookings</div>
        </div>
    </div></div>
    <div class="col-6 col-md-3"><div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="font-size: 2rem; color: var(--success-color); font-weight: 700;">{{ $stats['confirmed_bookings'] }}</div>
            <div style="color: var(--text-light); font-size: 0.9rem;">Confirmed</div>
        </div>
    </div></div>
    <div class="col-6 col-md-3"><div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="font-size: 2rem; color: var(--primary-color); font-weight: 700;">{{ $stats['total_members'] }}</div>
            <div style="color: var(--text-light); font-size: 0.9rem;">Members</div>
        </div>
    </div></div>
    <div class="col-6 col-md-3"><div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="font-size: 2rem; color: var(--primary-color); font-weight: 700;">{{ $stats['total_trainers'] }}</div>
            <div style="color: var(--text-light); font-size: 0.9rem;">Trainers</div>
        </div>
    </div></div>
</div>

<div class="d-flex gap-2 mb-4 flex-wrap">
    <button class="btn btn-amber" onclick="switchTab('bookings')">
        <i class="bi bi-calendar-check me-1"></i>Bookings
    </button>
    <button class="btn btn-dark-custom" onclick="switchTab('members')">
        <i class="bi bi-people me-1"></i>Members
    </button>
    <button class="btn btn-dark-custom" onclick="switchTab('trainers')">
        <i class="bi bi-person-badge me-1"></i>Trainers
    </button>
</div>

<!-- Bookings Tab -->
<div id="bookingsTab">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Manage Bookings</h3>
        </div>
        <div class="card-body">
            <table>
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Member</th>
                        <th>Trainer</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td><strong>{{ $booking->booking_reference }}</strong></td>
                            <td>{{ $booking->user->name }}</td>
                            <td>{{ $booking->trainer->name }}</td>
                            <td>{{ $booking->session_date->format('M j, Y') }}</td>
                            <td>{{ $booking->time_slot }}</td>
                            <td>
                                <span class="badge {{ $booking->isConducted() ? 'badge-success' : 'badge-warning' }}">
                                    {{ $booking->isConducted() ? 'Conducted' : ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td>
                                @unless ($booking->isConducted())
                                    <form method="POST" action="{{ route('staff.bookings.conduct', $booking) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-amber"
                                                onclick="return confirm('Mark this session as conducted? This unlocks the Post-Training Plan for the member.')">
                                            Mark Conducted
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-dark-custom" disabled>Conducted</button>
                                @endunless
                                <form method="POST" action="{{ route('staff.bookings.destroy', $booking) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger ms-1"
                                            onclick="return confirm('Delete this booking? This cannot be undone.')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($bookings->isEmpty())
                <div style="text-align: center; padding: 2rem; color: var(--text-light);">
                    No bookings yet. Bookings will appear here.
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Members Tab -->
<div id="membersTab" class="hidden">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Registered Members</h3>
        </div>
        <div class="card-body">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>Fitness Level</th>
                        <th>Goals</th>
                        <th>Special Needs</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($members as $member)
                        <tr>
                            <td><strong>{{ $member->name }}</strong></td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->age }}</td>
                            <td>{{ $member->profile->fitness_level ?? '—' }}</td>
                            <td>{{ collect($member->profile->goals ?? [])->implode(', ') ?: 'General fitness' }}</td>
                            <td>{{ collect($member->profile->special_populations ?? [])->implode(', ') ?: 'None' }}</td>
                            <td>{{ $member->created_at->format('M j, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($members->isEmpty())
                <div style="text-align: center; padding: 2rem; color: var(--text-light);">
                    No members registered yet.
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Trainers Tab -->
<div id="trainersTab" class="hidden">
    <div class="grid grid-3">
        @foreach ($trainers as $trainer)
            <div class="card">
                <div class="card-header" style="text-align: center;">
                    <h3 class="card-title">{{ $trainer->name }}</h3>
                    <p class="card-subtitle">{{ $trainer->specialization }} Specialist</p>
                </div>
                <div class="card-body">
                    <div style="background: var(--light-bg); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                        <div style="display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 0.5rem;">
                            <span>Upcoming Bookings:</span>
                            <span>{{ $trainer->upcoming_bookings_count }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; font-weight: 600;">
                            <span>Total Clients:</span>
                            <span>{{ $trainer->total_clients }}</span>
                        </div>
                    </div>
                    <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 1rem;">{{ $trainer->bio }}</p>
                    <a href="mailto:{{ $trainer->email }}" class="btn btn-sm btn-amber w-100">Contact</a>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection

@push('scripts')
<script>
    function switchTab(tab) {
        ['bookings', 'members', 'trainers'].forEach(t => {
            document.getElementById(t + 'Tab').classList.add('hidden');
        });
        document.getElementById(tab + 'Tab').classList.remove('hidden');
    }
</script>
@endpush
