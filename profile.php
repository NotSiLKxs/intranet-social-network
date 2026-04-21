<?php
$page_title = 'Profile';
include('header.php');
include('session.php');

$stats = fetch_member_stats($conn, $session_id);
$profileProgress = profile_completion($user_row);
$photoPreviews = fetch_member_photo_previews($conn, $session_id, 4);
?>
<body class="app-page">
<?php include('navbar.php'); ?>
<main class="app-page-shell">
  <div class="container">
    <section class="page-hero">
      <div class="page-hero-grid">
        <div>
          <span class="eyebrow">Personal Workspace Identity</span>
          <h1 class="hero-title">Your profile should look complete, clear, and useful.</h1>
          <p class="hero-copy">Use your profile as the main reference point for teammates, shared context, and a more complete internal identity.</p>
          <div class="hero-actions">
            <a class="btn btn-success" href="edit_profile.php"><?php echo app_icon('pencil'); ?> Edit profile</a>
            <a class="btn-secondary-solid" href="change_pic.php"><?php echo app_icon('camera'); ?> Change photo</a>
          </div>
        </div>
        <div class="hero-stat-panel">
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Completion</span>
              <span class="metric-card-icon"><?php echo app_icon('ok-circle'); ?></span>
            </div>
            <strong><?php echo (int) $profileProgress; ?>%</strong>
            <p>Profile ready</p>
          </article>
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Posts</span>
              <span class="metric-card-icon"><?php echo app_icon('share'); ?></span>
            </div>
            <strong><?php echo (int) $stats['posts']; ?></strong>
            <p>Published</p>
          </article>
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Connections</span>
              <span class="metric-card-icon"><?php echo app_icon('group'); ?></span>
            </div>
            <strong><?php echo (int) $stats['friends']; ?></strong>
            <p>In network</p>
          </article>
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Gallery</span>
              <span class="metric-card-icon"><?php echo app_icon('picture'); ?></span>
            </div>
            <strong><?php echo (int) $stats['photos']; ?></strong>
            <p>Stored</p>
          </article>
        </div>
      </div>
    </section>

    <?php render_flash('profile_success', 'success'); ?>
    <?php render_flash('profile_error', 'danger'); ?>
    <?php render_flash('picture_success', 'success'); ?>
    <?php render_flash('picture_error', 'danger'); ?>

    <div class="page-grid page-grid--sidebar">
      <aside>
        <section class="surface-card profile-card">
          <img class="avatar" src="<?php echo h($image); ?>" alt="Profile avatar">
          <span class="eyebrow eyebrow-light">Current Identity</span>
          <h3><?php echo h(member_display_name($user_row)); ?></h3>
          <p class="muted">@<?php echo h($user_row['username']); ?></p>
          <div class="stat-pill-row">
            <span class="stat-pill"><?php echo h(display_gender($user_row['gender'])); ?></span>
            <span class="stat-pill"><?php echo h($user_row['mobile'] !== '' ? $user_row['mobile'] : 'Mobile missing'); ?></span>
          </div>
          <div class="progress-shell">
            <div class="label-row">
              <span>Profile readiness</span>
              <span><?php echo (int) $profileProgress; ?>%</span>
            </div>
            <div class="progress-track">
              <div class="progress-fill" style="width: <?php echo (int) $profileProgress; ?>%;"></div>
            </div>
          </div>
          <div class="quick-links">
            <a class="quick-link" href="edit_profile.php"><span>Update account details</span><?php echo app_icon('angle-right'); ?></a>
            <a class="quick-link" href="photos.php"><span>Review your gallery</span><?php echo app_icon('angle-right'); ?></a>
            <a class="quick-link" href="home.php"><span>Back to team feed</span><?php echo app_icon('angle-right'); ?></a>
          </div>
        </section>
      </aside>

      <section>
        <section class="surface-card">
        <div class="section-heading">
          <div>
            <h2>Profile details</h2>
            <p>Key identity details, contact information, and profile context in one place.</p>
          </div>
        </div>
          <div class="detail-grid">
            <article class="detail-card">
              <span>Full name</span>
              <strong><?php echo h(member_display_name($user_row)); ?></strong>
            </article>
            <article class="detail-card">
              <span>Username</span>
              <strong>@<?php echo h($user_row['username']); ?></strong>
            </article>
            <article class="detail-card">
              <span>Gender</span>
              <strong><?php echo h(display_gender($user_row['gender'])); ?></strong>
            </article>
            <article class="detail-card">
              <span>Birth date</span>
              <strong><?php echo h($user_row['birthdate'] !== '' ? display_birthdate($user_row['birthdate']) : 'Not added yet'); ?></strong>
            </article>
            <article class="detail-card">
              <span>Work email</span>
              <strong><?php echo h($user_row['email'] !== '' ? $user_row['email'] : 'Not provided'); ?></strong>
            </article>
            <article class="detail-card">
              <span>Address</span>
              <p><?php echo h($user_row['address'] !== '' ? $user_row['address'] : 'No address saved yet.'); ?></p>
            </article>
            <article class="detail-card">
              <span>Mobile</span>
              <strong><?php echo h($user_row['mobile'] !== '' ? $user_row['mobile'] : 'Not provided'); ?></strong>
            </article>
            <article class="detail-card">
              <span>Status</span>
              <p><?php echo h($user_row['status'] !== '' ? $user_row['status'] : 'No current status shared.'); ?></p>
            </article>
            <article class="detail-card">
              <span>Role / Work</span>
              <p><?php echo h($user_row['work'] !== '' ? $user_row['work'] : 'No role entered yet.'); ?></p>
            </article>
            <article class="detail-card">
              <span>Inbox visibility</span>
              <strong><?php echo (int) $stats['messages']; ?> unread messages</strong>
            </article>
          </div>
        </section>

        <section class="surface-card">
          <div class="section-heading">
            <div>
              <h2>Latest gallery previews</h2>
              <p>Your most recent uploads, surfaced directly on the profile page.</p>
            </div>
            <a class="btn-secondary-solid" href="photos.php"><?php echo app_icon('picture'); ?> Open full gallery</a>
          </div>
          <?php if (!$photoPreviews) { ?>
            <div class="empty-state">
              <h3>No photos uploaded yet</h3>
              <p>Add a few images so your profile feels active and complete.</p>
            </div>
          <?php } else { ?>
            <div class="gallery-grid">
              <?php foreach ($photoPreviews as $photo) { ?>
                <article class="photo-card">
                  <a class="photo-view-trigger" href="photos.php">
                    <div class="photo-frame">
                      <img src="<?php echo h(resolve_gallery_path($photo['location'])); ?>" alt="Gallery preview">
                    </div>
                  </a>
                </article>
              <?php } ?>
            </div>
          <?php } ?>
        </section>
      </section>
    </div>
  </div>
</main>
<?php include('footer.php'); ?>
</body>
</html>
