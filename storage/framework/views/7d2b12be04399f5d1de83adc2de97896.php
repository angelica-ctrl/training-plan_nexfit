<?php $__env->startSection('title', 'Booking Confirmed - NexFit'); ?>

<?php $__env->startSection('page-header'); ?>
    <h1>Booking Confirmed</h1>
    <p>We can't wait to see you</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="alert alert-success">
    <strong>Booking Confirmed!</strong>
</div>

<div class="card" style="max-width: 700px; margin: 2rem auto;">
    <div class="card-header">
        <h3 class="card-title">Your Booking Details</h3>
    </div>
    <div class="card-body">
        <div style="line-height: 2;">
            <div><strong>Booking Reference:</strong> <span style="color: var(--primary-color); font-weight: 700;"><?php echo e($booking->booking_reference); ?></span></div>
            <div><strong>Trainer:</strong> <?php echo e($booking->trainer->name); ?> (<?php echo e($booking->trainer->specialization); ?>)</div>
            <div><strong>Date:</strong> <?php echo e($booking->session_date->format('l, F j, Y')); ?></div>
            <div><strong>Time:</strong> <?php echo e($booking->time_slot); ?></div>
            <div><strong>Your Name:</strong> <?php echo e($booking->user->name); ?></div>
            <div><strong>Email:</strong> <?php echo e($booking->user->email); ?></div>
            <?php if($booking->session_notes): ?>
                <div><strong>Notes:</strong> <?php echo e($booking->session_notes); ?></div>
            <?php endif; ?>
            <div style="margin-top: 1.5rem; padding: 1rem; background: var(--light-bg); border-radius: 0.5rem;">
                <p style="color: var(--text-light); font-size: 0.9rem;">A confirmation email has been sent to <?php echo e($booking->user->email); ?></p>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <a href="<?php echo e(route('home')); ?>" class="btn btn-amber">Back to Home</a>
        <a href="<?php echo e(route('training-plan.show')); ?>" class="btn btn-dark-custom">View Training Plan</a>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Booking Confirmed!',
        text: 'Your session has been successfully booked.',
        timer: 3000,
        timerProgressBar: true,
        showConfirmButton: false,
        customClass: { popup: 'swal-nexfit' }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nexfit-training-plan\nexfit-training-plan\resources\views/booking/confirmation.blade.php ENDPATH**/ ?>