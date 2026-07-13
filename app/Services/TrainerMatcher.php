<?php

namespace App\Services;

use App\Models\Trainer;
use Exception;

/**
 * Ported 1:1 from the original trainer-matcher.php.
 *
 * NOTE: like the original, this still matches by hardcoded trainer ID
 * (1 = Sophia/Pilates, 2 = Ethan/PT, 3 = Camille/Special Population).
 * That's a known limitation carried over from the legacy prototype —
 * fine as long as trainers are seeded in that order, but worth
 * revisiting later in favor of matching on `specialization` instead.
 */
class TrainerMatcher
{
    private const VALID_POPULATIONS = ['pregnancy', 'senior', 'pwd', 'medical_condition'];
    private const SOPHIA_GOALS = ['flexibility', 'posture', 'core_strength', 'mobility', 'balance'];
    private const ETHAN_GOALS = ['strength', 'muscle_building', 'weight_management', 'functional_fitness'];

    /**
     * @param  array{special_populations?: mixed, fitness_goals?: mixed, fitness_level?: string}  $user
     * @return array{primary: array, backup: ?array, all: array}
     */
    public function matchTrainer(array $user): array
    {
        $trainers = Trainer::orderBy('id')->get();

        if ($trainers->isEmpty()) {
            throw new Exception('No trainers found in the database.');
        }

        $user['special_populations'] = $this->sanitizeArray(
            $this->decodeField($user['special_populations'] ?? []),
            self::VALID_POPULATIONS
        );
        $user['fitness_goals'] = $this->sanitizeArray(
            $this->decodeField($user['fitness_goals'] ?? []),
            null
        );

        $scores = [];

        foreach ($trainers as $trainer) {
            $score = $this->calculateMatchScore($user, $trainer);
            $scores[] = [
                'trainer' => $trainer,
                'score' => $score['total'],
                'reasoning' => $score['reasoning'],
            ];
        }

        usort($scores, fn ($a, $b) => $b['score'] <=> $a['score']);

        if ($scores[0]['score'] === 0) {
            foreach ($scores as $i => $entry) {
                if ($entry['trainer']->id == 2) {
                    $top = $scores[$i];
                    $top['reasoning'] = ['Default match — general fitness trainer'];
                    array_unshift($scores, $top);
                    array_splice($scores, $i + 1, 1);
                    break;
                }
            }
        }

        return [
            'primary' => $scores[0],
            'backup' => $scores[1] ?? null,
            'all' => $scores,
        ];
    }

    private function decodeField($value): array
    {
        if (is_array($value)) {
            return $value;
        }
        if (is_string($value)) {
            return json_decode($value, true) ?? [];
        }

        return [];
    }

    private function sanitizeArray(array $arr, ?array $whitelist): array
    {
        $filtered = array_filter($arr, function ($v) use ($whitelist) {
            if (! is_string($v) || trim($v) === '') {
                return false;
            }
            if ($whitelist !== null && ! in_array(trim($v), $whitelist, true)) {
                return false;
            }

            return true;
        });

        return array_values(array_map('trim', $filtered));
    }

    private function calculateMatchScore(array $user, Trainer $trainer): array
    {
        $score = 0;
        $reasoning = [];

        if (! empty($user['special_populations'])) {
            $popMap = [
                'pregnancy' => 100,
                'senior' => 90,
                'pwd' => 85,
                'medical_condition' => 95,
            ];

            foreach ($user['special_populations'] as $pop) {
                if (isset($popMap[$pop]) && $trainer->id == 3) {
                    $score += $popMap[$pop];
                    $reasoning[] = 'Specialized in '.str_replace('_', ' ', $pop);
                }
            }

            if ($trainer->id == 3 && $score >= 85) {
                return ['total' => $score, 'reasoning' => $reasoning];
            }
        }

        if ($trainer->id == 3) {
            return ['total' => 0, 'reasoning' => ['No special population needs']];
        }

        if (! empty($user['fitness_goals'])) {
            foreach ($user['fitness_goals'] as $goal) {
                if ($trainer->id == 1 && in_array($goal, self::SOPHIA_GOALS, true)) {
                    $score += 35;
                    $reasoning[] = 'Pilates expertise in '.str_replace('_', ' ', $goal);
                }
                if ($trainer->id == 2 && in_array($goal, self::ETHAN_GOALS, true)) {
                    $score += 35;
                    $reasoning[] = 'PT expertise in '.str_replace('_', ' ', $goal);
                }
            }
        }

        if (! empty($user['fitness_level'])) {
            if ($user['fitness_level'] === 'fundamentals' && $trainer->id == 1) {
                $score += 10;
                $reasoning[] = 'Great for beginners';
            }
            if ($user['fitness_level'] === 'advanced' && $trainer->id == 2) {
                $score += 15;
                $reasoning[] = 'Experienced with advanced clients';
            }
        }

        return [
            'total' => max(0, $score),
            'reasoning' => ! empty($reasoning) ? $reasoning : ['General match'],
        ];
    }
}
