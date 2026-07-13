<?php $__env->startSection('title', 'Staff Dashboard - NexFit'); ?>

<?php $__env->startSection('page-header'); ?>
    <h1>Staff Dashboard</h1>
    <p>Manage bookings, members, and trainers</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="font-size: 2rem; color: var(--primary-color); font-weight: 700;"><?php echo e($stats['total_bookings']); ?></div>
            <div style="color: var(--text-light); font-size: 0.9rem;">Total Bookings</div>
        </div>
    </div></div>
    <div class="col-6 col-md-3"><div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="font-size: 2rem; color: var(--success-color); font-weight: 700;"><?php echo e($stats['confirmed_bookings']); ?></div>
            <div style="color: var(--text-light); font-size: 0.9rem;">Confirmed</div>
        </div>
    </div></div>
    <div class="col-6 col-md-3"><div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="font-size: 2rem; color: var(--primary-color); font-weight: 700;"><?php echo e($stats['total_members']); ?></div>
            <div style="color: var(--text-light); font-size: 0.9rem;">Members</div>
        </div>
    </div></div>
    <div class="col-6 col-md-3"><div class="card">
        <div class="card-body" style="text-align: center;">
            <div style="font-size: 2rem; color: var(--primary-color); font-weight: 700;"><?php echo e($stats['total_trainers']); ?></div>
            <div style="color: var(--text-light); font-size: 0.9rem;">Trainers</div>
        </div>
    </div></div>
</div>

<div class="d-flex gap-2 mb-4 flex-wrap">
    <button class="btn btn-amber" onclick="switchTab('bookings')">
        <i class="bi bi-calendar-check me-1"></i>Bookings
    </button>
    <button class="btn btn-dark-custom" onclick="switchTab('members')">
        <i class="bi bi-people me-1"></i>Members
    </button>
    <button class="btn btn-dark-custom" onclick="switchTab('trainers')">
        <i class="bi bi-person-badge me-1"></i>Trainers
    </button>
</div>

<!-- Bookings Tab -->
<div id="bookingsTab">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Manage Bookings</h3>
        </div>
        <div class="card-body">
            <table>
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Member</th>
                        <th>Trainer</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><strong><?php echo e($booking->booking_reference); ?></strong></td>
                            <td><?php echo e($booking->user->name); ?></td>
                            <td><?php echo e($booking->trainer->name); ?></td>
                            <td><?php echo e($booking->session_date->format('M j, Y')); ?></td>
                            <td><?php echo e($booking->time_slot); ?></td>
                            <td>
                                <span class="badge <?php echo e($booking->isConducted() ? 'badge-success' : 'badge-warning'); ?>">
                                    <?php echo e($booking->isConducted() ? 'Conducted' : ucfirst($booking->status)); ?>

                                </span>
                            </td>
                            <td>
                                <?php if (! ($booking->isConducted())): ?>
                                    <form method="POST" action="<?php echo e(route('staff.bookings.conduct', $booking)); ?>" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-sm btn-amber"
                                                onclick="return confirm('Mark this session as conducted? This unlocks the Post-Training Plan for the member.')">
                                            Mark Conducted
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-dark-custom" disabled>Conducted</button>
                                <?php endif; ?>
                                <form method="POST" action="<?php echo e(route('staff.bookings.destroy', $booking)); ?>" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-danger ms-1"
                                            onclick="return confirm('Delete this booking? This cannot be undone.')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            <?php if($bookings->isEmpty()): ?>
                <div style="text-align: center; padding: 2rem; color: var(--text-light);">
                    No bookings yet. Bookings will appear here.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Members Tab -->
<div id="membersTab" class="hidden">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Registered Members</h3>
        </div>
        <div class="card-body">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>Fitness Level</th>
                        <th>Goals</th>
                        <th>Special Needs</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><strong><?php echo e($member->name); ?></strong></td>
                            <td><?php echo e($member->email); ?></td>
                            <td><?php echo e($member->age); ?></td>
                            <td><?php echo e($member->profile->fitness_level ?? '—'); ?></td>
                            <td><?php echo e(collect($member->profile->goals ?? [])->implode(', ') ?: 'General fitness'); ?></td>
                            <td><?php echo e(collect($member->profile->special_populations ?? [])->implode(', ') ?: 'None'); ?></td>
                            <td><?php echo e($member->created_at->format('M j, Y')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
            <?php if($members->isEmpty()): ?>
                <div style="text-align: center; padding: 2rem; color: var(--text-light);">
                    No members registered yet.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Trainers Tab -->
<div id="trainersTab" class="hidden">
    <div class="grid grid-3">
        <?php $__currentLoopData = $trainers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trainer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card">
                <div class="card-header" style="text-align: center;">
                    <h3 class="card-title"><?php echo e($trainer->name); ?></h3>
                    <p class="card-subtitle"><?php echo e($trainer->specialization); ?> Specialist</p>
                </div>
                <div class="card-body">
                    <div style="background: var(--light-bg); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;">
                        <div style="display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 0.5rem;">
                            <span>Upcoming Bookings:</span>
                            <span><?php echo e($trainer->upcoming_bookings_count); ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; font-weight: 600;">
                            <span>Total Clients:</span>
                            <span><?php echo e($trainer->total_clients); ?></span>
                        </div>
                    </div>
                    <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 1rem;"><?php echo e($trainer->bio); ?></p>
                    <a href="mailto:<?php echo e($trainer->email); ?>" class="btn btn-sm btn-amber w-100">Contact</a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function switchTab(tab) {
        ['bookings', 'members', 'trainers'].forEach(t => {
            document.getElementById(t + 'Tab').classList.add('hidden');
        });
        document.getElementById(tab + 'Tab').classList.remove('hidden');
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nexfit-training-plan\nexfit-training-plan\resources\views/staff/dashboard.blade.php ENDPATH**/ ?>