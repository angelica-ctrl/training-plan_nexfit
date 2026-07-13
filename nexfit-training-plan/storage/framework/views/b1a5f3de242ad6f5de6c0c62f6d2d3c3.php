<?php $__env->startSection('title', 'Book a Session - NexFit'); ?>

<?php $__env->startSection('page-header'); ?>
    <h1>Book Your Session</h1>
    <p>Select your preferred trainer and time slot</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php if(! $user): ?>
    <div class="alert alert-warning">
        <strong>Complete Your Profile First</strong>
        <p>You need to complete your profile before booking. Your profile helps us provide better recommendations.</p>
        <a href="<?php echo e(route('profile.create')); ?>" class="btn btn-amber mt-2">Complete Profile</a>
    </div>
<?php else: ?>
    <form method="POST" action="<?php echo e(route('booking.store')); ?>" style="max-width: 700px; margin: 2rem auto;">
        <?php echo csrf_field(); ?>

        <!-- Step 1: Trainer Selection -->
        <div class="card" style="margin-bottom: 2rem;">
            <div class="card-header">
                <h3 class="card-title">Step 1: Select Trainer</h3>
            </div>
            <div class="card-body">
                <div class="grid grid-1">
                    <?php $__currentLoopData = $trainers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trainer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="radio-item" style="display: flex; align-items: center; padding: 1rem; border: 2px solid var(--border-color); border-radius: 0.5rem; cursor: pointer;">
                            <input type="radio" name="trainer_id" value="<?php echo e($trainer->id); ?>" required
                                   style="width: 20px; height: 20px; cursor: pointer;"
                                   <?php if(old('trainer_id') == $trainer->id): echo 'checked'; endif; ?>>
                            <div style="margin-left: 1rem; flex: 1;">
                                <div style="font-weight: 700; font-size: 1.1rem;"><?php echo e($trainer->name); ?></div>
                                <div style="color: var(--text-light); font-size: 0.9rem;"><?php echo e($trainer->specialization); ?></div>
                                <div style="color: var(--text-light); font-size: 0.85rem;"><?php echo e($trainer->rating); ?>/5 &middot; <?php echo e($trainer->total_clients); ?> clients</div>
                            </div>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <!-- Step 2: Date & Time -->
        <div class="card" style="margin-bottom: 2rem;">
            <div class="card-header">
                <h3 class="card-title">Step 2: Select Date & Time</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="bookingDate">Preferred Date *</label>
                    <input type="date" id="bookingDate" name="booking_date" required
                           min="<?php echo e(now()->toDateString()); ?>" value="<?php echo e(old('booking_date')); ?>">
                    <?php $__errorArgs = ['booking_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label>Preferred Time Slot *</label>
                    <div class="radio-group">
                        <?php $__currentLoopData = ['09:00' => '9:00 AM - 10:00 AM', '10:15' => '10:15 AM - 11:15 AM', '17:00' => '5:00 PM - 6:00 PM']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="radio-item">
                                <input type="radio" name="booking_time" value="<?php echo e($value); ?>" required
                                       <?php if(old('booking_time') === $value): echo 'checked'; endif; ?>> <?php echo e($label); ?>

                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3: Session Details -->
        <div class="card" style="margin-bottom: 2rem;">
            <div class="card-header">
                <h3 class="card-title">Step 3: Session Details</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="sessionNotes">Any Special Notes? (Optional)</label>
                    <textarea id="sessionNotes" name="session_notes"
                              placeholder="e.g., focus on upper body, past injury to shoulder, etc."><?php echo e(old('session_notes')); ?></textarea>
                </div>

                <div class="form-group">
                    <label class="checkbox-item">
                        <input type="checkbox" name="agree_terms" required> I agree to the terms and conditions
                    </label>
                </div>
            </div>
        </div>

        <div class="card-footer" style="justify-content: space-between;">
            <a href="<?php echo e(route('home')); ?>" class="btn btn-dark-custom">Back</a>
            <button type="submit" class="btn btn-amber btn-lg">Complete Booking</button>
        </div>
    </form>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nexfit-training-plan\nexfit-training-plan\resources\views/booking/create.blade.php ENDPATH**/ ?>