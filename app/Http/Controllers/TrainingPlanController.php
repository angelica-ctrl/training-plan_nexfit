<?php

namespace App\Http\Controllers;

use App\Models\TrainingPlan;
use App\Models\User;
use App\Services\TrainerMatcher;
use App\Services\TrainingPlanGenerator;
use Illuminate\Http\Request;
use Throwable;

class TrainingPlanController extends Controller
{
    public function __construct(
        private TrainerMatcher $matcher,
        private TrainingPlanGenerator $generator
    ) {}

    public function show(Request $request)
    {
        $user = $this->currentUser($request);

        if (! $user || ! $user->profile) {
            return view('training-plan.show', [
                'user' => null,
                'trainerMatch' => null,
                'currentPlan' => null,
                'sessionConducted' => false,
            ]);
        }

        $trainerMatch = null;
        try {
            $trainerMatch = $this->matcher->matchTrainer([
                'special_populations' => $user->profile->special_populations,
                'fitness_goals' => $user->profile->goals,
                'fitness_level' => $user->profile->fitness_level,
            ]);
        } catch (Throwable $e) {
            // No trainers seeded yet — handled in the view.
        }

        $currentPlan = TrainingPlan::where('user_id', $user->id)
            ->where('is_current', true)
            ->latest()
            ->first();

        $sessionConducted = $user->bookings()->where('status', 'conducted')->exists();

        return view('training-plan.show', compact('user', 'trainerMatch', 'currentPlan', 'sessionConducted'));
    }

    public function generate(Request $request)
    {
        $user = $this->currentUser($request);

        if (! $user || ! $user->profile) {
            return response()->json([
                'success' => false,
                'message' => 'Please complete your profile before generating a training plan.',
            ], 422);
        }

        try {
            $profile = $user->profile;
            $result = $this->generator->generatePlan($user, [
                'fitness_level' => $profile->fitness_level,
                'goals' => $profile->goals,
                'special_populations' => $profile->special_populations,
                'medical_conditions' => $profile->medical_conditions,
                'exercise_experience' => $profile->exercise_experience,
            ]);

            return response()->json([
                'success' => true,
                'plan' => $result['plan'],
                'trainer' => $result['trainer'],
                'message' => 'Training plan generated successfully',
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function regenerate(Request $request)
    {
        $user = $this->currentUser($request);

        if ($user) {
            TrainingPlan::where('user_id', $user->id)->update(['is_current' => false]);
        }

        return redirect()->route('training-plan.show');
    }

    private function currentUser(Request $request): ?User
    {
        $userId = $request->session()->get('nexfit_user_id');

        return $userId ? User::with('profile')->find($userId) : null;
    }
}
