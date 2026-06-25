<?php require APPROOT . '/views/inc/header.php'; ?>

<div class="auth-container">
    <h2>Welcome Back</h2>
    <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.9rem;">Sign in to manage your orders.</p>

    <?php if (isset($_GET['success']) && $_GET['success'] == 'registered') : ?>
        <div style="background-color: var(--success-bg); color: var(--success-text); padding: 0.75rem; border-radius: 6px; margin-bottom: 1.25rem; font-size: 0.875rem; font-weight: 500;">
            Registration complete! You can now log in.
        </div>
    <?php endif; ?>

    <form action="<?php echo URLROOT; ?>/auth/login" method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" class="form-control <?php echo (!empty($data['username_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['username']; ?>">
            <span class="invalid-feedback"><?php echo $data['username_err']; ?></span>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['password']; ?>">
            <span class="invalid-feedback"><?php echo $data['password_err']; ?></span>
        </div>

        <button type="submit" class="btn-block">Sign In</button>
    </form>

    <p style="margin-top: 1.5rem; text-align: center; font-size: 0.9rem;">
        Don't have an account yet? <a href="<?php echo URLROOT; ?>/auth/register" style="color: var(--primary-color); text-decoration: none; font-weight: 500;">Create one here</a>
    </p>
</div>

<?php require APPROOT . '/views/inc/footer.php'; ?>