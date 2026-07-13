@extends('layouts.app')

@section('title', 'My Profile - NexFit')

@section('page-header')
    <h1>Complete Your Profile</h1>
    <p>Answer our questionnaires so we can match you with the perfect trainer</p>
@endsection

@section('content')

@php
    $profile = $existingProfile?->profile;
    $old = fn ($key, $default = null) => old($key, data_get($profile, $key, $default));
    $oldArray = fn ($key) => old($key, data_get($profile, $key, []));
@endphp

@if (session('success'))
    <div class="alert alert-success">
        <strong>&#10003; Profile Complete!</strong> {{ session('success') }} You can now:
        <ul style="margin-top: 1rem; margin-left: 1.5rem;">
            <li><a href="{{ route('training-plan.show') }}">Generate your AI Training Plan</a></li>
            <li><a href="{{ route('booking.create') }}">Book a session with your matched trainer</a></li>
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('profile.store') }}">
    @csrf

    <!-- Step 1: Basic Info -->
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h3 class="card-title">Step 1: Basic Information</h3>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="your@email.com"
                       value="{{ old('email', $existingProfile?->email) }}">
                @error('email') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required placeholder="Your Name"
                       value="{{ old('name', $existingProfile?->name) }}">
            </div>

            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" id="age" name="age" required min="13" max="100" placeholder="25"
                       value="{{ old('age', $existingProfile?->age) }}">
            </div>
        </div>
    </div>

    <!-- Step 2: Fitness Assessment -->
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h3 class="card-title">Step 2: Fitness Assessment</h3>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label>What is your current fitness level?</label>
                <div class="radio-group">
                    @foreach (['fundamentals' => 'Beginner (Fundamentals)', 'mid-level' => 'Intermediate (Mid-Level)', 'advanced' => 'Advanced'] as $value => $label)
                        <label class="radio-item">
                            <input type="radio" name="fitness_level" value="{{ $value }}"
                                   @checked($old('fitness_level', 'fundamentals') === $value) required> {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label for="exercise_experience">How long have you been exercising?</label>
                <select id="exercise_experience" name="exercise_experience" required>
                    <option value="">Select your experience level</option>
                    @foreach ([
                        'none' => 'Never - This will be my first time',
                        '1-3-months' => '1-3 months',
                        '3-6-months' => '3-6 months',
                        '6-12-months' => '6-12 months',
                        '1-2-years' => '1-2 years',
                        '2plus-years' => '2+ years',
                    ] as $value => $label)
                        <option value="{{ $value }}" @selected($old('exercise_experience') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Step 3: Fitness Goals -->
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h3 class="card-title">Step 3: Fitness Goals</h3>
            <p class="card-subtitle">Select all that apply</p>
        </div>
        <div class="card-body">
            <div class="checkbox-group">
                @foreach ([
                    'strength' => 'Build Strength',
                    'muscle_building' => 'Muscle Building',
                    'weight_management' => 'Weight Management',
                    'flexibility' => 'Improve Flexibility',
                    'posture' => 'Improve Posture',
                    'core_strength' => 'Core Strength',
                    'functional_fitness' => 'Functional Fitness',
                    'general_health' => 'General Health & Wellness',
                ] as $value => $label)
                    <label class="checkbox-item">
                        <input type="checkbox" name="fitness_goals[]" value="{{ $value }}"
                               @checked(in_array($value, $oldArray('goals')))> {{ $label }}
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Step 4: Schedule Preference -->
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h3 class="card-title">Step 4: Schedule Preference</h3>
            <p class="card-subtitle">When do you prefer to train?</p>
        </div>
        <div class="card-body">
            <div class="checkbox-group">
                @foreach (['09:00' => '9:00 AM - 10:00 AM', '10:15' => '10:15 AM - 11:15 AM', '17:00' => '5:00 PM - 6:00 PM'] as $value => $label)
                    <label class="checkbox-item">
                        <input type="checkbox" name="schedule_preference[]" value="{{ $value }}"
                               @checked(in_array($value, $oldArray('schedule_preference')))> {{ $label }}
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Step 5: Special Populations & Medical History -->
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h3 class="card-title">Step 5: Special Populations & Health</h3>
            <p class="card-subtitle">Help us understand your special needs</p>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label>Do any of the following apply? (Select all that apply)</label>
                <div class="checkbox-group">
                    @foreach ([
                        'pregnancy' => 'Currently Pregnant',
                        'senior' => 'Senior (65+ years old)',
                        'pwd' => 'Person with Disability (PWD)',
                        'medical_condition' => 'Medical Condition/Limitation',
                    ] as $value => $label)
                        <label class="checkbox-item">
                            <input type="checkbox" name="special_populations[]" value="{{ $value }}"
                                   @checked(in_array($value, $oldArray('special_populations')))> {{ $label }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label for="medical_history">Medical History / Current Health Conditions</label>
                <textarea id="medical_history" name="medical_history"
                          placeholder="e.g., hypertension, asthma, previous injuries, etc. (optional)">{{ old('medical_history', data_get($profile, 'medical_conditions')) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card-footer" style="justify-content: space-between;">
        <a href="{{ route('home') }}" class="btn btn-dark-custom">Back</a>
        <button type="submit" class="btn btn-amber btn-lg">Save Profile & Continue</button>
    </div>
</form>

@endsection

@push('scripts')
<script>
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Profile Saved!',
            timer: 2800,
            timerProgressBar: true,
            showConfirmButton: false,
            customClass: { popup: 'swal-nexfit' }
        });
    @endif
</script>
@endpush
