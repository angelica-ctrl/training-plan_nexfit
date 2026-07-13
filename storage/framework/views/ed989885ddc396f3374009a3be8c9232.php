<?php $__env->startSection('title', 'My Profile - NexFit'); ?>

<?php $__env->startSection('page-header'); ?>
    <h1>Complete Your Profile</h1>
    <p>Answer our questionnaires so we can match you with the perfect trainer</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php
    $profile = $existingProfile?->profile;
    $old = fn ($key, $default = null) => old($key, data_get($profile, $key, $default));
    $oldArray = fn ($key) => old($key, data_get($profile, $key, []));
?>

<?php if(session('success')): ?>
    <div class="alert alert-success">
        <strong>&#10003; Profile Complete!</strong> <?php echo e(session('success')); ?> You can now:
        <ul style="margin-top: 1rem; margin-left: 1.5rem;">
            <li><a href="<?php echo e(route('training-plan.show')); ?>">Generate your AI Training Plan</a></li>
            <li><a href="<?php echo e(route('booking.create')); ?>">Book a session with your matched trainer</a></li>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('profile.store')); ?>">
    <?php echo csrf_field(); ?>

    <!-- Step 1: Basic Info -->
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h3 class="card-title">Step 1: Basic Information</h3>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="your@email.com"
                       value="<?php echo e(old('email', $existingProfile?->email)); ?>">
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required placeholder="Your Name"
                       value="<?php echo e(old('name', $existingProfile?->name)); ?>">
            </div>

            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" id="age" name="age" required min="13" max="100" placeholder="25"
                       value="<?php echo e(old('age', $existingProfile?->age)); ?>">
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
                    <?php $__currentLoopData = ['fundamentals' => 'Beginner (Fundamentals)', 'mid-level' => 'Intermediate (Mid-Level)', 'advanced' => 'Advanced']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="radio-item">
                            <input type="radio" name="fitness_level" value="<?php echo e($value); ?>"
                                   <?php if($old('fitness_level', 'fundamentals') === $value): echo 'checked'; endif; ?> required> <?php echo e($label); ?>

                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="form-group">
                <label for="exercise_experience">How long have you been exercising?</label>
                <select id="exercise_experience" name="exercise_experience" required>
                    <option value="">Select your experience level</option>
                    <?php $__currentLoopData = [
                        'none' => 'Never - This will be my first time',
                        '1-3-months' => '1-3 months',
                        '3-6-months' => '3-6 months',
                        '6-12-months' => '6-12 months',
                        '1-2-years' => '1-2 years',
                        '2plus-years' => '2+ years',
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php if($old('exercise_experience') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                <?php $__currentLoopData = [
                    'strength' => 'Build Strength',
                    'muscle_building' => 'Muscle Building',
                    'weight_management' => 'Weight Management',
                    'flexibility' => 'Improve Flexibility',
                    'posture' => 'Improve Posture',
                    'core_strength' => 'Core Strength',
                    'functional_fitness' => 'Functional Fitness',
                    'general_health' => 'General Health & Wellness',
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="checkbox-item">
                        <input type="checkbox" name="fitness_goals[]" value="<?php echo e($value); ?>"
                               <?php if(in_array($value, $oldArray('goals'))): echo 'checked'; endif; ?>> <?php echo e($label); ?>

                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                <?php $__currentLoopData = ['09:00' => '9:00 AM - 10:00 AM', '10:15' => '10:15 AM - 11:15 AM', '17:00' => '5:00 PM - 6:00 PM']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="checkbox-item">
                        <input type="checkbox" name="schedule_preference[]" value="<?php echo e($value); ?>"
                               <?php if(in_array($value, $oldArray('schedule_preference'))): echo 'checked'; endif; ?>> <?php echo e($label); ?>

                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    <?php $__currentLoopData = [
                        'pregnancy' => 'Currently Pregnant',
                        'senior' => 'Senior (65+ years old)',
                        'pwd' => 'Person with Disability (PWD)',
                        'medical_condition' => 'Medical Condition/Limitation',
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="checkbox-item">
                            <input type="checkbox" name="special_populations[]" value="<?php echo e($value); ?>"
                                   <?php if(in_array($value, $oldArray('special_populations'))): echo 'checked'; endif; ?>> <?php echo e($label); ?>

                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="form-group">
                <label for="medical_history">Medical History / Current Health Conditions</label>
                <textarea id="medical_history" name="medical_history"
                          placeholder="e.g., hypertension, asthma, previous injuries, etc. (optional)"><?php echo e(old('medical_history', data_get($profile, 'medical_conditions'))); ?></textarea>
            </div>
        </div>
    </div>

    <div class="card-footer" style="justify-content: space-between;">
        <a href="<?php echo e(route('home')); ?>" class="btn btn-dark-custom">Back</a>
        <button type="submit" class="btn btn-amber btn-lg">Save Profile & Continue</button>
    </div>
</form>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    <?php if(session('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Profile Saved!',
            timer: 2800,
            timerProgressBar: true,
            showConfirmButton: false,
            customClass: { popup: 'swal-nexfit' }
        });
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nexfit-training-plan\nexfit-training-plan\resources\views/profile/create.blade.php ENDPATH**/ ?>