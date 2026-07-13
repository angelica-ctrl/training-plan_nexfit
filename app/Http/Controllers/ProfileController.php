<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function create(Request $request)
    {
        $existingProfile = null;
        if ($userId = $request->session()->get('nexfit_user_id')) {
            $existingProfile = User::with('profile')->find($userId);
        }

        return view('profile.create', compact('existingProfile'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'name' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'min:13', 'max:100'],
            'fitness_level' => ['required', 'in:fundamentals,mid-level,advanced'],
            'exercise_experience' => ['required', 'string'],
            'fitness_goals' => ['array'],
            'fitness_goals.*' => ['string'],
            'schedule_preference' => ['array'],
            'schedule_preference.*' => ['string'],
            'special_populations' => ['array'],
            'special_populations.*' => ['string'],
            'medical_history' => ['nullable', 'string'],
        ]);

        // Upsert the user (mirrors the legacy saveUserDB upsert-by-email behaviour).
        $user = User::updateOrCreate(
            ['email' => $data['email']],
            [
                'unique_id' => 'USR'.strtoupper(substr(md5($data['email'].time()), 0, 8)),
                'name' => $data['name'],
                'age' => $data['age'],
                'profile_completed' => true,
            ]
        );

        UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'fitness_level' => $data['fitness_level'],
                'exercise_experience' => $data['exercise_experience'],
                'special_populations' => $data['special_populations'] ?? [],
                'goals' => $data['fitness_goals'] ?? [],
                'schedule_preference' => $data['schedule_preference'] ?? [],
                'medical_conditions' => $data['medical_history'] ?? '',
                'profile_data' => $data,
            ]
        );

        $request->session()->put('nexfit_user_id', $user->id);
        $request->session()->put('nexfit_user_email', $user->email);

        return redirect()
            ->route('profile.create')
            ->with('success', 'Your profile has been saved successfully.');
    }
}
