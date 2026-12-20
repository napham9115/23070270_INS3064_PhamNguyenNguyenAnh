<section class="card auth-card">
    <h1>Login</h1>
    <?php if ($error !== ''): ?>
        <div class="flash flash-error"><?php echo e($error); ?></div>
    <?php endif; ?>
    <form method="post" action="<?php echo e(routeUrl('/login/process')); ?>">
        <?php echo \App\Core\Csrf::field(); ?>
        <div class="field">
            <label for="username">Username or Email</label>
            <input id="username" name="username" type="text" required value="<?php echo e($value); ?>">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>
        </div>
        <div class="field checkbox-field">
            <input id="remember_me" name="remember_me" type="checkbox" value="1">
            <label for="remember_me">Remember me</label>
        </div>
        <div class="actions">
            <button class="btn btn-primary" type="submit">Login</button>
            <a class="btn" href="<?php echo e(routeUrl('/register')); ?>">Register</a>
        </div>
    </form>
</section>
