<?php
$page_title = 'Profile Photo';
include('header.php');
include('session.php');

$profileProgress = profile_completion($user_row);
?>
<body class="app-page">
<?php include('navbar.php'); ?>
<main class="app-page-shell">
  <div class="container">
    <section class="page-hero">
      <div class="page-hero-grid">
        <div>
          <span class="eyebrow">Image Update</span>
          <h1 class="hero-title">Refresh the profile photo that represents you inside the workspace.</h1>
          <p class="hero-copy">Upload a clear JPG, PNG, or GIF up to 2 MB and replace the current avatar everywhere it appears in the workspace.</p>
          <div class="hero-actions">
            <a class="btn-secondary-solid" href="profile.php"><?php echo app_icon('angle-left'); ?> Back to profile</a>
            <a class="btn-secondary-solid" href="edit_profile.php"><?php echo app_icon('pencil'); ?> Edit profile details</a>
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
              <span class="metric-card-label">Accepted files</span>
              <span class="metric-card-icon"><?php echo app_icon('upload'); ?></span>
            </div>
            <strong>JPG / PNG / GIF</strong>
            <p>Up to 2 MB</p>
          </article>
        </div>
      </div>
    </section>

    <div class="page-grid page-grid--split">
      <section class="surface-card profile-card">
        <img class="avatar" src="<?php echo h($image); ?>" alt="Current profile avatar">
        <span class="eyebrow eyebrow-light">Current Photo</span>
        <h3><?php echo h(member_display_name($user_row)); ?></h3>
        <p class="muted">This is the image teammates currently see across the feed, profile, and network views.</p>
      </section>

      <section class="surface-card">
        <div class="section-heading">
          <div>
            <h2>Upload a new profile photo</h2>
            <p>Choose a clear image to make the network feel more polished and personal.</p>
          </div>
        </div>
        <?php render_flash('picture_success', 'success'); ?>
        <?php render_flash('picture_error', 'danger'); ?>
        <form class="field-grid field-grid--single" method="post" action="update_profile_picture.php" enctype="multipart/form-data">
          <?php echo csrf_input(); ?>
          <div class="field-group">
            <label for="image">Choose image</label>
            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif" required>
            <p class="helper-text">Recommended: a square image with enough contrast to read well in small avatar sizes.</p>
          </div>
          <div class="hero-actions hero-actions--flush">
            <button type="submit" class="btn btn-success"><?php echo app_icon('upload'); ?> Upload photo</button>
            <a class="btn-secondary-solid" href="profile.php"><?php echo app_icon('remove'); ?> Keep current photo</a>
          </div>
        </form>
      </section>
    </div>
  </div>
</main>
<?php include('footer.php'); ?>
</body>
</html>
