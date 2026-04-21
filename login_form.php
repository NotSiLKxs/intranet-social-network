<form method="post" action="login.php" autocomplete="on">
    <?php echo csrf_input(); ?>
    <div class="auth-card-header">
        <span class="eyebrow">Welcome Back</span>
        <h3>Sign in to your workspace.</h3>
        <p>Access your feed, network, inbox, and team gallery from one internal dashboard.</p>
    </div>
    <?php render_flash('auth_error', 'danger'); ?>
    <?php render_flash('register_success', 'success'); ?>
    <div class="auth-form-grid">
        <p>
            <label for="username">Username</label>
            <input id="username" name="username" maxlength="30" required="required" type="text" placeholder="Enter your username" autocomplete="username" autocapitalize="none" spellcheck="false" />
        </p>
        <p>
            <label for="password">Password</label>
            <input id="password" name="password" required="required" type="password" placeholder="Enter your password" autocomplete="current-password" />
        </p>
        <p class="auth-note">Use the account you created for this internal environment. Passwords are stored securely.</p>
        <p class="login button">
            <input type="submit" name="login" value="Sign In" />
        </p>
    </div>
    <p class="change_link">
        New here and need an account?
        <a href="#toregister" class="to_register">Create account</a>
    </p>
</form>
