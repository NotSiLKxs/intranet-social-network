<?php
$stats = fetch_member_stats($conn, $session_id);
$navSearchValue = normalize_text($_GET['search'] ?? '', 50);
?>
<header class="navbar navbar-fixed-top app-topbar" role="banner">
  <div class="container">
    <div class="navbar-header">
      <button class="navbar-toggle collapsed app-topbar-toggle" type="button" aria-controls="app-nav-collapse" aria-expanded="false">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a href="home.php" class="navbar-brand brand-lockup">
        <span class="brand-mark">IL</span>
        <span class="brand-copy">
          <strong>InsideLink</strong>
          <small>Workplace Network</small>
        </span>
      </a>
    </div>
    <nav class="collapse navbar-collapse app-nav-collapse" id="app-nav-collapse" role="navigation">
      <ul class="nav navbar-nav app-nav-links">
        <li class="<?php echo is_active_page('home') ? 'active' : ''; ?>"><a href="home.php"><?php echo app_icon('home'); ?> Feed</a></li>
        <li class="<?php echo is_active_page('profile') || is_active_page('edit_profile') || is_active_page('change_pic') ? 'active' : ''; ?>"><a href="profile.php"><?php echo app_icon('user'); ?> Profile</a></li>
        <li class="<?php echo is_active_page('photos') ? 'active' : ''; ?>"><a href="photos.php"><?php echo app_icon('picture'); ?> Gallery</a></li>
        <li class="<?php echo is_active_page('friends') || is_active_page('search') ? 'active' : ''; ?>"><a href="friends.php"><?php echo app_icon('group'); ?> Network</a></li>
        <li class="<?php echo is_active_page('message') ? 'active' : ''; ?>"><a href="message.php"><?php echo app_icon('envelope'); ?> Inbox</a></li>
      </ul>

      <div class="navbar-right app-topbar-tools">
        <form class="navbar-form app-search" method="get" action="search.php" role="search">
          <div class="form-group">
            <label class="sr-only" for="nav-search">Search people</label>
            <input type="text" name="search" class="form-control" id="nav-search" maxlength="50" placeholder="Search people or usernames" value="<?php echo h($navSearchValue); ?>" autocomplete="off" spellcheck="false">
          </div>
        </form>
        <div class="app-user-chip">
          <img src="<?php echo h($image); ?>" alt="Profile avatar">
          <div>
            <strong><?php echo h(member_display_name($user_row)); ?></strong>
            <span><?php echo (int) $stats['messages']; ?> unread items</span>
          </div>
        </div>
        <form method="post" action="logout.php" class="app-logout-form">
          <?php echo csrf_input(); ?>
          <button type="submit" class="btn btn-nav-ghost"><?php echo app_icon('signout'); ?> Sign out</button>
        </form>
      </div>
    </nav>
  </div>
</header>
