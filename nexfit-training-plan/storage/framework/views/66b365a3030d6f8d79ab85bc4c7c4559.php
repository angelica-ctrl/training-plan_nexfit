<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'NexFit'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('home')); ?>">NexFit</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('trainers.*') ? 'active' : ''); ?>" href="<?php echo e(route('trainers.index')); ?>">Trainers</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>" href="<?php echo e(route('profile.create')); ?>">My Profile</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('training-plan.*') ? 'active' : ''); ?>" href="<?php echo e(route('training-plan.show')); ?>">Training Plans</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('booking.*') ? 'active' : ''); ?>" href="<?php echo e(route('booking.create')); ?>">Book Session</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('staff.*') ? 'active' : ''); ?>" href="<?php echo e(route('staff.index')); ?>">Staff</a></li>
            </ul>
        </div>
    </div>
</nav>

<?php if (! empty(trim($__env->yieldContent('page-header')))): ?>
    <div class="page-header">
        <div class="container">
            <?php echo $__env->yieldContent('page-header'); ?>
        </div>
    </div>
<?php endif; ?>

<main class="<?php echo $__env->yieldContent('main-class', 'container py-4'); ?>">
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer>
    <div class="container">
        <p>&copy; <?php echo e(date('Y')); ?> NexFit. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\nexfit-training-plan\nexfit-training-plan\resources\views/layouts/app.blade.php ENDPATH**/ ?>