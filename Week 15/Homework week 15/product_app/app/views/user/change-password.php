<section class="card auth-card">
    <h1>Change Password</h1>
    <form method="post" action="<?php echo e(routeUrl('/change-password/process')); ?>">
        <?php echo \App\Core\Csrf::field(); ?>
        <div class="field">
            <label for="current_password">Current Password</label>
            <input id="current_password" name="current_password" type="password" required>
            <?php if (!empty($errors['current_password'])): ?><span class="error-text"><?php echo e($errors['current_password']); ?></span><?php endif; ?>
        </div>
        <div class="field">
            <label for="new_password">New Password</label>
            <input id="new_password" name="new_password" type="password" minlength="8" required>
            <?php if (!empty($errors['new_password'])): ?><span class="error-text"><?php echo e($errors['new_password']); ?></span><?php endif; ?>
        </div>
        <div class="field">
            <label for="confirm_password">Confirm New Password</label>
            <input id="confirm_password" name="confirm_password" type="password" minlength="8" required>
            <?php if (!empty($errors['confirm_password'])): ?><span class="error-text"><?php echo e($errors['confirm_password']); ?></span><?php endif; ?>
        </div>
        <div class="actions">
            <button class="btn btn-primary" type="submit">Change Password</button>
            <a class="btn" href="<?php echo e(routeUrl('/profile')); ?>">Back to Profile</a>
        </div>
    </form>
</section>
