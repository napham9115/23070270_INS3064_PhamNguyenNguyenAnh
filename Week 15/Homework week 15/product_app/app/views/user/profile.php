<section class="card">
    <div class="page-heading">
        <h1>My Profile</h1>
        <a class="btn" href="<?php echo e(routeUrl('/change-password')); ?>">Change Password</a>
    </div>
    <dl class="profile-meta">
        <dt>Username</dt><dd><?php echo e($user['username']); ?></dd>
        <dt>Registration date</dt><dd><?php echo e($user['created_at']); ?></dd>
    </dl>
    <form method="post" action="<?php echo e(routeUrl('/profile/update')); ?>">
        <?php echo \App\Core\Csrf::field(); ?>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="100" required value="<?php echo e($user['email']); ?>">
            <?php if (!empty($errors['email'])): ?><span class="error-text"><?php echo e($errors['email']); ?></span><?php endif; ?>
        </div>
        <button class="btn btn-primary" type="submit">Update Email</button>
    </form>
</section>
