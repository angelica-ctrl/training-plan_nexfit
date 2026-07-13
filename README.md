# NexFit — AI-Assisted Training Plan (Laravel port)

This is a standalone Laravel conversion of the raw-PHP `training_plan.zip`
prototype (profile → trainer matching → AI training plan → booking → staff
dashboard). It's built as its own Laravel app for now, since you mentioned
this will eventually become a module inside the main NexFit Laravel project.

## What changed vs. the original PHP prototype

- **No more `localStorage`.** Profile, trainer match, bookings, and generated
  plans are now real rows in MySQL, tied together by a `nexfit_user_id`
  session value (still no login system — matches the original's no-login
  public flow).
- **`database.php` → Eloquent models** (`User`, `UserProfile`, `Trainer`,
  `Booking`, `TrainingPlan`) + migrations.
- **`trainer-matcher.php` → `App\Services\TrainerMatcher`**, ported logic
  1:1 (including the hardcoded trainer-ID matching — see the note in that
  file).
- **`training-plan-generator.php` → `App\Services\TrainingPlanGenerator`**,
  same Gemini prompt/parsing, calls the API via Laravel's `Http` client
  instead of raw cURL, and falls back to the same default plan when there's
  no API key.
- **`api/generate-plan.php` → `POST /training-plan/generate`**, called via
  `fetch()` from the training plan page, same as before.
- Every page (`index.php`, `profile.php`, `trainers.php`, `booking.php`,
  `training-plan.php`, `staff-dashboard.php`) is now a Blade view under a
  shared `layouts/app.blade.php`, wired to real controllers/routes.
- `styles.css` → `public/css/app.css`, and the training-plan page's inline
  `<style>` block → `public/css/training-plan.css`.

## Setup

1. Copy `.env.example` to `.env` and fill in your DB credentials:
   ```
   cp .env.example .env
   ```
2. Install dependencies:
   ```
   composer install
   ```
3. Generate the app key:
   ```
   php artisan key:generate
   ```
4. Create the database (e.g. `nexfit_training_plan`) in phpMyAdmin/MySQL,
   then run:
   ```
   php artisan migrate --seed
   ```
   This creates all 5 tables and seeds the 3 trainers (Sophia, Ethan,
   Dr. Torres) with the same bios/ratings as the original prototype.
5. (Optional) Add your Gemini API key to `.env`:
   ```
   GEMINI_API_KEY=your-key-here
   ```
   Without it, the app automatically uses the same default plan text the
   original PHP fallback used — nothing breaks.
6. Serve it:
   ```
   php artisan serve
   ```

## Flow

1. `/profile` — fill out the questionnaire → creates/updates `users` +
   `user_profiles`, stores the user id in session.
2. `/training-plan` — matches a trainer server-side and lets the member
   generate an AI plan (pre-training bullets show immediately; post-training
   bullets stay locked until a staff member marks a session as conducted).
3. `/booking` — pick a trainer, date, and time slot → creates a `bookings`
   row.
4. `/staff` — see all bookings/members/trainers, mark a session conducted
   (unlocks that member's post-training plan) or delete a booking.

## Known limitation carried over from the original

Trainer matching is keyed off **trainer ID** (1 = Pilates, 2 = Personal
Training, 3 = Special Population), not the `specialization` column. That's
exactly how `trainer-matcher.php` worked, so it's preserved for parity —
just make sure trainers stay seeded in that order, or refactor
`TrainerMatcher` to match on `specialization` instead if you want it to be
less fragile.
