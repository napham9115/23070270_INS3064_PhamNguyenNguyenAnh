<section class="card auth-card">
    <h1>Register</h1>
    <form method="post" action="<?php echo e(routeUrl('/register/process')); ?>">
        <?php echo \App\Core\Csrf::field(); ?>
        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" maxlength="50" required value="<?php echo e($values['username']); ?>">
            <?php if (!empty($errors['username'])): ?><span class="error-text"><?php echo e($errors['username']); ?></span><?php endif; ?>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="100" required value="<?php echo e($values['email']); ?>">
            <?php if (!empty($errors['email'])): ?><span class="error-text"><?php echo e($errors['email']); ?></span><?php endif; ?>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" minlength="8" required>
            <?php if (!empty($errors['password'])): ?><span class="error-text"><?php echo e($errors['password']); ?></span><?php endif; ?>
        </div>
        <div class="field">
            <label for="confirm_password">Confirm Password</label>
            <input id="confirm_password" name="confirm_password" type="password" minlength="8" required>
            <?php if (!empty($errors['confirm_password'])): ?><span class="error-text"><?php echo e($errors['confirm_password']); ?></span><?php endif; ?>
        </div>
        <div class="actions">
            <button class="btn btn-primary" type="submit">Create Account</button>
            <a class="btn" href="<?php echo e(routeUrl('/login')); ?>">Already have an account?</a>
        </div>
    </form>
</section>
