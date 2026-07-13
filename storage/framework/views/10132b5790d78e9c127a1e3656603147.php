<?php $__env->startSection('title', 'Meet Our Trainers - NexFit'); ?>

<?php $__env->startSection('page-header'); ?>
    <h1>Meet Our Expert Trainers</h1>
    <p>Certified professionals dedicated to your fitness journey</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <div class="grid grid-1">
        <?php $__currentLoopData = $trainers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trainer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card">
                <div class="card-header" style="text-align: center;">
                    <h2 class="card-title"><?php echo e($trainer->name); ?></h2>
                    <p class="card-subtitle"><?php echo e($trainer->specialization); ?> Specialist</p>
                </div>
                <div class="card-body">
                    <div style="background: var(--bg-tint); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-around; text-align: center;">
                            <div>
                                <div style="font-size: 1.5rem; color: var(--amber); font-weight: 700;"><?php echo e($trainer->experience_years); ?>+</div>
                                <div style="font-size: 0.9rem; color: var(--text-muted);">Years</div>
                            </div>
                            <div>
                                <div style="font-size: 1.5rem; color: var(--amber); font-weight: 700;"><?php echo e($trainer->total_clients); ?></div>
                                <div style="font-size: 0.9rem; color: var(--text-muted);">Clients</div>
                            </div>
                            <div>
                                <div style="font-size: 1.5rem; color: var(--amber); font-weight: 700;">&#9733;<?php echo e($trainer->rating); ?></div>
                                <div style="font-size: 0.9rem; color: var(--text-muted);">Rating</div>
                            </div>
                        </div>
                    </div>

                    <h4 style="margin-bottom: 0.5rem;">About <?php echo e(\Illuminate\Support\Str::before($trainer->name, ' ')); ?></h4>
                    <p style="margin-bottom: 1.5rem;"><?php echo e($trainer->bio); ?></p>

                    <?php if($trainer->certifications): ?>
                        <h4 style="margin-bottom: 0.5rem;">Certifications</h4>
                        <ul style="margin-bottom: 1.5rem; margin-left: 1.5rem;">
                            <?php $__currentLoopData = $trainer->certifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($cert); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>

                    <a href="<?php echo e(route('booking.create')); ?>" class="btn btn-amber w-100 mt-3">Book with <?php echo e(\Illuminate\Support\Str::before($trainer->name, ' ')); ?></a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- Comparison Table -->
    <div style="margin-top: 4rem;">
        <h2 style="text-align: center; margin-bottom: 2rem;">Trainer Comparison</h2>
        <table>
            <thead>
                <tr>
                    <th>Criteria</th>
                    <?php $__currentLoopData = $trainers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trainer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <th><?php echo e($trainer->name); ?></th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Specialty</strong></td>
                    <?php $__currentLoopData = $trainers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trainer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td><?php echo e($trainer->specialization); ?></td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <tr>
                    <td><strong>Experience</strong></td>
                    <?php $__currentLoopData = $trainers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trainer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td><?php echo e($trainer->experience_years); ?>+ years</td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <tr>
                    <td><strong>Client Count</strong></td>
                    <?php $__currentLoopData = $trainers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trainer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td><?php echo e($trainer->total_clients); ?>+</td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <tr>
                    <td><strong>Rating</strong></td>
                    <?php $__currentLoopData = $trainers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trainer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <td>&#9733;&#9733;&#9733;&#9733;&#9733; <?php echo e($trainer->rating); ?></td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="text-align: center; margin-top: 3rem;">
        <a href="<?php echo e(route('profile.create')); ?>" class="btn btn-amber btn-lg">Get Started Today</a>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nexfit-training-plan\nexfit-training-plan\resources\views/trainers/index.blade.php ENDPATH**/ ?>