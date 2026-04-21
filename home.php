<?php
$page_title = 'Feed';
include('header.php');
include('session.php');

$stats = fetch_member_stats($conn, $session_id);
$profileProgress = profile_completion($user_row);
$recentMembers = fetch_recent_members($conn, 4, $session_id);
$query = $conn->query(
    'SELECT post.*, members.firstname, members.lastname, members.image, members.work, members.status
     FROM post
     LEFT JOIN members ON members.member_id = post.member_id
     ORDER BY post.date_posted DESC, post.post_id DESC'
);
$posts = $query->fetchAll();
?>
<body class="app-page">
<?php include('navbar.php'); ?>
<main class="app-page-shell">
  <div class="container">
    <section class="page-hero">
      <div class="page-hero-grid">
        <div>
          <span class="eyebrow">Daily Team Feed</span>
          <h1 class="hero-title">Share quick updates and stay visible across the intranet.</h1>
          <p class="hero-copy">Use the shared feed for announcements, quick wins, internal notes, and lightweight visibility across the team.</p>
          <div class="hero-actions">
            <a class="btn btn-success" href="#composer"><?php echo app_icon('share'); ?> Publish update</a>
            <a class="btn-secondary-solid" href="profile.php"><?php echo app_icon('user'); ?> Review profile</a>
          </div>
        </div>
        <div class="hero-stat-panel">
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
              <span class="metric-card-label">Network</span>
              <span class="metric-card-icon"><?php echo app_icon('group'); ?></span>
            </div>
            <strong><?php echo (int) $stats['friends']; ?></strong>
            <p>Connected</p>
          </article>
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Gallery</span>
              <span class="metric-card-icon"><?php echo app_icon('picture'); ?></span>
            </div>
            <strong><?php echo (int) $stats['photos']; ?></strong>
            <p>Stored</p>
          </article>
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Inbox</span>
              <span class="metric-card-icon"><?php echo app_icon('envelope'); ?></span>
            </div>
            <strong><?php echo (int) $stats['messages']; ?></strong>
            <p>Unread</p>
          </article>
        </div>
      </div>
    </section>

    <div class="page-grid page-grid--sidebar">
      <aside>
        <section class="surface-card profile-card">
          <img class="avatar" src="<?php echo h($image); ?>" alt="Profile avatar">
          <span class="eyebrow eyebrow-light">Your Profile</span>
          <h3><?php echo h(member_display_name($user_row)); ?></h3>
          <p class="muted"><?php echo h(member_headline($user_row)); ?></p>
          <div class="stat-pill-row">
            <span class="stat-pill"><?php echo h(display_gender($user_row['gender'])); ?></span>
            <span class="stat-pill"><?php echo h($user_row['address'] !== '' ? $user_row['address'] : 'Location not set'); ?></span>
          </div>
          <div class="progress-shell">
            <div class="label-row">
              <span>Profile completeness</span>
              <span><?php echo (int) $profileProgress; ?>%</span>
            </div>
            <div class="progress-track">
              <div class="progress-fill" style="width: <?php echo (int) $profileProgress; ?>%;"></div>
            </div>
          </div>
          <div class="quick-links">
            <a class="quick-link" href="edit_profile.php"><span>Edit profile details</span><?php echo app_icon('angle-right'); ?></a>
            <a class="quick-link" href="change_pic.php"><span>Update profile photo</span><?php echo app_icon('angle-right'); ?></a>
            <a class="quick-link" href="message.php"><span>Open private inbox</span><?php echo app_icon('angle-right'); ?></a>
          </div>
        </section>

        <section class="surface-card">
          <div class="section-heading">
            <div>
              <h3>New faces</h3>
              <p>Recently created profiles in the workspace.</p>
            </div>
          </div>
          <?php if (!$recentMembers) { ?>
            <div class="empty-state">
              <h3>No teammates yet</h3>
              <p>Create another account to start exploring the network experience.</p>
            </div>
          <?php } else { ?>
            <div class="stack-list">
              <?php foreach ($recentMembers as $member) { ?>
                <article class="stack-item">
                  <img src="<?php echo h(resolve_image_path($member['image'])); ?>" alt="Team member">
                  <div>
                    <strong><?php echo h(member_display_name($member)); ?></strong>
                    <span><?php echo h(member_headline($member) . ' • ' . format_presence_status($member['last_seen_at'] ?? '')); ?></span>
                  </div>
                </article>
              <?php } ?>
            </div>
          <?php } ?>
        </section>
      </aside>

      <section>
        <section class="surface-card" id="composer">
          <div class="section-heading">
            <div>
              <h2>Share something useful</h2>
              <p>Announcements, quick wins, internal updates, or lightweight team notes.</p>
            </div>
          </div>
          <?php render_flash('post_error', 'danger'); ?>
          <?php render_flash('post_success', 'success'); ?>
          <form method="post" action="post.php" class="composer-form">
            <?php echo csrf_input(); ?>
            <textarea name="content" maxlength="1000" placeholder="What is happening in your team today?" required></textarea>
            <div class="hero-actions hero-actions--sm">
              <button class="btn btn-success" type="submit"><?php echo app_icon('share'); ?> Publish post</button>
              <a class="btn-secondary-solid" href="photos.php"><?php echo app_icon('picture'); ?> Open gallery</a>
            </div>
          </form>
        </section>

        <section class="surface-card">
          <div class="section-heading">
            <div>
              <h2>Latest activity</h2>
              <p>Posts from everyone in the internal network, ordered by most recent activity.</p>
            </div>
          </div>
          <?php if (!$posts) { ?>
            <div class="empty-state">
              <h3>No posts yet</h3>
              <p>Be the first person to publish an update and make the feed feel alive.</p>
            </div>
          <?php } else { ?>
            <div class="feed-list">
              <?php foreach ($posts as $row) { ?>
                <?php
                $postedBy = trim($row['firstname'] . ' ' . $row['lastname']);
                $postedImage = resolve_image_path($row['image']);
                $headline = member_headline($row);
                $id = (int) $row['post_id'];
                ?>
                <article class="post-card">
                  <div class="post-head">
                    <div class="post-author">
                      <img src="<?php echo h($postedImage); ?>" alt="Post author">
                      <div>
                        <strong><?php echo h($postedBy); ?></strong>
                        <span><?php echo h($headline); ?><?php echo $row['date_posted'] ? ' • ' . h(format_datetime($row['date_posted'])) : ''; ?></span>
                      </div>
                    </div>
                    <?php if ((int) $row['member_id'] === (int) $session_id) { ?>
                      <form method="post" action="delete_post.php">
                        <?php echo csrf_input(); ?>
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <button type="submit" class="btn btn-danger"><?php echo app_icon('trash'); ?> Remove</button>
                      </form>
                    <?php } ?>
                  </div>
                  <div class="post-content"><?php echo nl2br(h($row['content'])); ?></div>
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
