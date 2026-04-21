<?php
$page_title = 'Edit Profile';
include('header.php');
include('session.php');

$profileProgress = profile_completion($user_row);
$currentGender = display_gender($user_row['gender']);
?>
<body class="app-page">
<?php include('navbar.php'); ?>
<main class="app-page-shell">
  <div class="container">
    <section class="page-hero">
      <div class="page-hero-grid">
        <div>
          <span class="eyebrow">Profile Editor</span>
          <h1 class="hero-title">Update the details that shape your internal identity.</h1>
          <p class="hero-copy">Keep your account details current, easier to scan, and more useful for teammates across the internal network.</p>
          <div class="hero-actions">
            <a class="btn-secondary-solid" href="profile.php"><?php echo app_icon('angle-left'); ?> Back to profile</a>
            <a class="btn-secondary-solid" href="change_pic.php"><?php echo app_icon('camera'); ?> Update profile photo</a>
          </div>
        </div>
        <div class="hero-stat-panel">
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Completion</span>
              <span class="metric-card-icon"><?php echo app_icon('ok-circle'); ?></span>
            </div>
            <strong><?php echo (int) $profileProgress; ?>%</strong>
            <p>Profile filled</p>
          </article>
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Current role</span>
              <span class="metric-card-icon"><?php echo app_icon('user'); ?></span>
            </div>
            <strong><?php echo h($user_row['work'] !== '' ? $user_row['work'] : 'Pending'); ?></strong>
            <p>Team context</p>
          </article>
        </div>
      </div>
    </section>

    <div class="page-grid page-grid--sidebar">
      <aside>
        <section class="surface-card profile-card">
          <img class="avatar" src="<?php echo h($image); ?>" alt="Profile avatar">
          <span class="eyebrow eyebrow-light">Editing Now</span>
          <h3><?php echo h(member_display_name($user_row)); ?></h3>
          <p class="muted">@<?php echo h($user_row['username']); ?></p>
          <div class="stat-pill-row">
            <span class="stat-pill"><?php echo h($currentGender); ?></span>
            <span class="stat-pill"><?php echo h($user_row['status'] !== '' ? $user_row['status'] : 'Status pending'); ?></span>
          </div>
          <div class="progress-shell">
            <div class="label-row">
              <span>Completion score</span>
              <span><?php echo (int) $profileProgress; ?>%</span>
            </div>
            <div class="progress-track">
              <div class="progress-fill" style="width: <?php echo (int) $profileProgress; ?>%;"></div>
            </div>
          </div>
          <div class="quick-links">
            <a class="quick-link" href="profile.php"><span>Preview public profile view</span><?php echo app_icon('angle-right'); ?></a>
            <a class="quick-link" href="photos.php"><span>Manage gallery assets</span><?php echo app_icon('angle-right'); ?></a>
          </div>
        </section>
      </aside>

      <section class="surface-card">
        <div class="section-heading">
          <div>
            <h2>Edit profile details</h2>
            <p>Keep the main identity fields complete, readable, and aligned with modern account settings patterns.</p>
          </div>
        </div>
        <?php render_flash('profile_error', 'danger'); ?>
        <form method="post" action="save_edit.php">
          <?php echo csrf_input(); ?>
          <div class="field-grid">
            <div class="field-group">
              <label for="username">Username</label>
              <input id="username" type="text" name="username" maxlength="30" required value="<?php echo h($user_row['username']); ?>" autocomplete="username" autocapitalize="none" spellcheck="false">
            </div>
            <div class="field-group">
              <label for="gender">Gender</label>
              <select id="gender" name="gender">
                <option value="Male" <?php echo $currentGender === 'Male' ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?php echo $currentGender === 'Female' ? 'selected' : ''; ?>>Female</option>
                <option value="Other" <?php echo $currentGender === 'Other' ? 'selected' : ''; ?>>Other</option>
              </select>
            </div>
            <div class="field-group">
              <label for="firstname">First name</label>
              <input id="firstname" type="text" name="firstname" maxlength="100" required value="<?php echo h($user_row['firstname']); ?>" autocomplete="given-name">
            </div>
            <div class="field-group">
              <label for="lastname">Last name</label>
              <input id="lastname" type="text" name="lastname" maxlength="100" required value="<?php echo h($user_row['lastname']); ?>" autocomplete="family-name">
            </div>
            <div class="field-group">
              <label for="email">Work email</label>
              <input id="email" name="email" type="email" maxlength="100" placeholder="name@company.local" value="<?php echo h($user_row['email']); ?>" autocomplete="email" inputmode="email" spellcheck="false">
            </div>
            <div class="field-group">
              <label for="birthdate">Birth date</label>
              <input id="birthdate" name="birthdate" type="date" min="1900-01-01" max="<?php echo h(date('Y-m-d')); ?>" value="<?php echo h(birthdate_form_value($user_row['birthdate'])); ?>" autocomplete="bday" data-open-picker="date">
            </div>
            <div class="field-group">
              <label for="address">Address</label>
              <input id="address" name="address" type="text" maxlength="100" placeholder="Add your city, office, or location" value="<?php echo h($user_row['address']); ?>" autocomplete="street-address">
            </div>
            <div class="field-group">
              <label for="mobile">Mobile</label>
              <input id="mobile" name="mobile" type="tel" maxlength="32" placeholder="Add your mobile number" value="<?php echo h($user_row['mobile']); ?>" autocomplete="tel" inputmode="tel">
            </div>
            <div class="field-group">
              <label for="status">Current status</label>
              <input id="status" name="status" type="text" maxlength="100" placeholder="Add your current availability or status" value="<?php echo h($user_row['status']); ?>">
            </div>
            <div class="field-group">
              <label for="work">Role / team</label>
              <input id="work" name="work" type="text" maxlength="100" placeholder="Add your role, team, or area of work" value="<?php echo h($user_row['work']); ?>" autocomplete="organization-title">
            </div>
          </div>
          <div class="hero-actions hero-actions--lg">
            <button name="save" class="btn btn-success" type="submit"><?php echo app_icon('save'); ?> Save changes</button>
            <a class="btn-secondary-solid" href="profile.php"><?php echo app_icon('remove'); ?> Cancel</a>
          </div>
        </form>
      </section>
    </div>
  </div>
</main>
<?php include('footer.php'); ?>
</body>
</html>
