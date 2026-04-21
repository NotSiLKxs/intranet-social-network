<form action="signup_save.php" method="post" autocomplete="on">
    <?php echo csrf_input(); ?>
    <div class="auth-card-header">
        <span class="eyebrow">Create Account</span>
        <h4>Start your team profile.</h4>
        <p>Join the internal network with a secure account, personal identity, and access to shared activity.</p>
    </div>
    <?php render_flash('register_error', 'danger'); ?>
    <div class="auth-form-grid two-up">
        <p>
            <label for="usernamesignup">Username</label>
            <input id="usernamesignup" name="username" maxlength="30" required="required" type="text" placeholder="Choose a username" autocomplete="username" autocapitalize="none" spellcheck="false" />
        </p>
        <p>
            <label for="passwordsignup">Password</label>
            <input id="passwordsignup" name="password" minlength="8" required="required" type="password" placeholder="At least 8 characters" autocomplete="new-password" />
        </p>
        <p>
            <label for="firstnamesignup">First name</label>
            <input id="firstnamesignup" name="firstname" required="required" type="text" placeholder="Enter your first name" autocomplete="given-name" />
        </p>
        <p>
            <label for="lastnamesignup">Last name</label>
            <input id="lastnamesignup" name="lastname" required="required" type="text" placeholder="Enter your last name" autocomplete="family-name" />
        </p>
        <p class="auth-span-full">
            <label for="gendersignup">Gender</label>
            <select id="gendersignup" name="gender" required>
                <option value="">Select an option</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>
        </p>
        <p class="auth-note auth-span-full">You can complete the rest of your profile after joining. InsideLink is designed for a local intranet environment rather than a public website.</p>
        <p class="signin button auth-span-full">
            <input type="submit" value="Create Account" />
        </p>
    </div>
    <p class="change_link">
        Already registered?
        <a href="#tologin" class="to_register">Sign in</a>
    </p>
</form>
