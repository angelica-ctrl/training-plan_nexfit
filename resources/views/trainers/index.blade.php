@extends('layouts.app')

@section('title', 'Meet Our Trainers - NexFit')

@section('page-header')
    <h1>Meet Our Expert Trainers</h1>
    <p>Certified professionals dedicated to your fitness journey</p>
@endsection

@section('content')

    <div class="grid grid-1">
        @foreach ($trainers as $trainer)
            <div class="card">
                <div class="card-header" style="text-align: center;">
                    <h2 class="card-title">{{ $trainer->name }}</h2>
                    <p class="card-subtitle">{{ $trainer->specialization }} Specialist</p>
                </div>
                <div class="card-body">
                    <div style="background: var(--bg-tint); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-around; text-align: center;">
                            <div>
                                <div style="font-size: 1.5rem; color: var(--amber); font-weight: 700;">{{ $trainer->experience_years }}+</div>
                                <div style="font-size: 0.9rem; color: var(--text-muted);">Years</div>
                            </div>
                            <div>
                                <div style="font-size: 1.5rem; color: var(--amber); font-weight: 700;">{{ $trainer->total_clients }}</div>
                                <div style="font-size: 0.9rem; color: var(--text-muted);">Clients</div>
                            </div>
                            <div>
                                <div style="font-size: 1.5rem; color: var(--amber); font-weight: 700;">&#9733;{{ $trainer->rating }}</div>
                                <div style="font-size: 0.9rem; color: var(--text-muted);">Rating</div>
                            </div>
                        </div>
                    </div>

                    <h4 style="margin-bottom: 0.5rem;">About {{ \Illuminate\Support\Str::before($trainer->name, ' ') }}</h4>
                    <p style="margin-bottom: 1.5rem;">{{ $trainer->bio }}</p>

                    @if ($trainer->certifications)
                        <h4 style="margin-bottom: 0.5rem;">Certifications</h4>
                        <ul style="margin-bottom: 1.5rem; margin-left: 1.5rem;">
                            @foreach ($trainer->certifications as $cert)
                                <li>{{ $cert }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <a href="{{ route('booking.create') }}" class="btn btn-amber w-100 mt-3">Book with {{ \Illuminate\Support\Str::before($trainer->name, ' ') }}</a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Comparison Table -->
    <div style="margin-top: 4rem;">
        <h2 style="text-align: center; margin-bottom: 2rem;">Trainer Comparison</h2>
        <table>
            <thead>
                <tr>
                    <th>Criteria</th>
                    @foreach ($trainers as $trainer)
                        <th>{{ $trainer->name }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Specialty</strong></td>
                    @foreach ($trainers as $trainer)
                        <td>{{ $trainer->specialization }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td><strong>Experience</strong></td>
                    @foreach ($trainers as $trainer)
                        <td>{{ $trainer->experience_years }}+ years</td>
                    @endforeach
                </tr>
                <tr>
                    <td><strong>Client Count</strong></td>
                    @foreach ($trainers as $trainer)
                        <td>{{ $trainer->total_clients }}+</td>
                    @endforeach
                </tr>
                <tr>
                    <td><strong>Rating</strong></td>
                    @foreach ($trainers as $trainer)
                        <td>&#9733;&#9733;&#9733;&#9733;&#9733; {{ $trainer->rating }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>

    <div style="text-align: center; margin-top: 3rem;">
        <a href="{{ route('profile.create') }}" class="btn btn-amber btn-lg">Get Started Today</a>
    </div>

@endsection
