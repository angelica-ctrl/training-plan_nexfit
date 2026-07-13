<?php

namespace Database\Seeders;

use App\Models\Trainer;
use Illuminate\Database\Seeder;

class TrainerSeeder extends Seeder
{
    public function run(): void
    {
        $trainers = [
            [
                'name' => 'Sophia Martinez',
                'email' => 'sophia.martinez@fiturban.com',
                'specialization' => 'Pilates',
                'experience_years' => 6,
                'bio' => 'Certified Pilates instructor specializing in core strength, posture correction, flexibility, and body alignment. Focuses on Pilates classes for beginners and advanced participants.',
                'rating' => 4.9,
                'total_clients' => 156,
                'color' => 'purple',
                'certifications' => ['Pilates Instructor Certification', 'Core Strength Specialist', 'Mat and Reformer Pilates'],
                'available_slots' => ['09:00', '10:15', '17:00'],
            ],
            [
                'name' => 'Ethan Reyes',
                'email' => 'ethan.reyes@fiturban.com',
                'specialization' => 'Personal Training',
                'experience_years' => 8,
                'bio' => 'Professional personal trainer specializing in strength training, weight management, muscle building, and functional fitness. Designs personalized workout programs for one-on-one sessions.',
                'rating' => 4.8,
                'total_clients' => 203,
                'color' => 'blue',
                'certifications' => ['NASM Certified Personal Trainer', 'Strength & Conditioning Specialist', 'Advanced Training Techniques'],
                'available_slots' => ['09:00', '10:15', '17:00'],
            ],
            [
                'name' => 'Dr. Camille Torres',
                'email' => 'camille.torres@fiturban.com',
                'specialization' => 'Special Population',
                'experience_years' => 12,
                'bio' => 'Licensed fitness and wellness specialist trained in special population exercise programs including pregnant women, senior citizens, PWDs, and individuals with medical limitations.',
                'rating' => 5.0,
                'total_clients' => 98,
                'color' => 'green',
                'certifications' => ['Licensed Fitness Specialist', 'Therapeutic Exercise', 'Adaptive Exercise for PWDs'],
                'available_slots' => ['09:00', '10:15', '17:00'],
            ],
        ];

        foreach ($trainers as $trainer) {
            Trainer::updateOrCreate(['email' => $trainer['email']], $trainer);
        }
    }
}
