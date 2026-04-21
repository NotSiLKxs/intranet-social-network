<?php
$page_title = 'Network';
include('header.php');
include('session.php');

$stats = fetch_member_stats($conn, $session_id);
$friends = fetch_friends($conn, $session_id);
?>
<body class="app-page">
<?php include('navbar.php'); ?>
<main class="app-page-shell">
  <div class="container">
    <section class="page-hero">
      <div class="page-hero-grid">
        <div>
          <span class="eyebrow">Internal Network</span>
          <h1 class="hero-title">Keep your teammate connections visible and actionable.</h1>
          <p class="hero-copy">Build a usable internal directory of teammates you can recognize quickly and message directly when needed.</p>
          <div class="hero-actions">
            <a class="btn btn-success" href="search.php"><?php echo app_icon('search'); ?> Discover people</a>
            <a class="btn-secondary-solid" href="message.php"><?php echo app_icon('envelope'); ?> Open inbox</a>
          </div>
        </div>
        <div class="hero-stat-panel">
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
              <span class="metric-card-label">Feed access</span>
              <span class="metric-card-icon"><?php echo app_icon('home'); ?></span>
            </div>
            <strong>Shared</strong>
            <p>Shared view</p>
          </article>
        </div>
      </div>
    </section>

    <section class="surface-card">
      <div class="section-heading">
        <div>
          <h2>Your network</h2>
          <p>Connections become more useful once you can message them directly and spot them quickly.</p>
        </div>
      </div>
      <?php render_flash('friend_success', 'success'); ?>
      <?php render_flash('friend_error', 'danger'); ?>
      <?php if (!$friends) { ?>
        <div class="empty-state">
          <h3>No connections yet</h3>
          <p>Search for teammates and add the first people to your internal network.</p>
          <a class="btn btn-success" href="search.php"><?php echo app_icon('search'); ?> Search teammates</a>
        </div>
      <?php } else { ?>
        <div class="person-grid">
          <?php foreach ($friends as $row) { ?>
            <?php
            $friendName = trim($row['firstname'] . ' ' . $row['lastname']);
            $friendImage = resolve_image_path($row['image']);
            $friendId = (int) $row['friend_member_id'];
            ?>
            <article class="person-card">
              <div class="person-card-head">
                <img src="<?php echo h($friendImage); ?>" alt="Friend avatar">
                <div>
                  <strong><?php echo h($friendName); ?></strong>
                  <span><?php echo h(member_headline($row) . ' • ' . format_presence_status($row['last_seen_at'] ?? '')); ?></span>
                </div>
              </div>
              <p class="helper-text">This person is already part of your internal network, so you can message them directly from the inbox screen.</p>
              <div class="person-actions">
                <a class="btn-secondary-solid" href="message.php?recipient=<?php echo $friendId; ?>"><?php echo app_icon('envelope'); ?> Message</a>
                <form method="post" action="delete_friend.php">
                  <?php echo csrf_input(); ?>
                  <input type="hidden" name="friend_id" value="<?php echo $friendId; ?>">
                  <button type="submit" class="btn btn-danger"><?php echo app_icon('remove'); ?> Remove</button>
                </form>
              </div>
            </article>
          <?php } ?>
        </div>
      <?php } ?>
    </section>
  </div>
</main>
<?php include('footer.php'); ?>
</body>
</html>
