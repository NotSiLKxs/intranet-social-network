<?php
$page_title = 'Search People';
include('header.php');
include('session.php');

$search = normalize_text($_GET['search'] ?? '', 50);
$results = array();
$friendIds = fetch_friend_ids($conn, $session_id);
$currentSearchPath = $search !== '' ? 'search.php?search=' . rawurlencode($search) : 'search.php';

if ($search !== '') {
    $searchPattern = '%' . $search . '%';
    $statement = $conn->prepare(
        'SELECT member_id, firstname, lastname, username, image, work, status, last_seen_at
         FROM members
         WHERE member_id <> ?
           AND (firstname LIKE ? OR lastname LIKE ? OR username LIKE ?)
         ORDER BY firstname ASC, lastname ASC'
    );
    $statement->execute(array($session_id, $searchPattern, $searchPattern, $searchPattern));
    $results = $statement->fetchAll();
}
?>
<body class="app-page">
<?php include('navbar.php'); ?>
<main class="app-page-shell">
  <div class="container">
    <section class="page-hero">
      <div class="page-hero-grid">
        <div>
          <span class="eyebrow">People Discovery</span>
          <h1 class="hero-title">Find teammates by name or username and grow your network.</h1>
          <p class="hero-copy">Search the directory by name or username and quickly decide who should be part of your internal network.</p>
        </div>
        <div class="hero-stat-panel">
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Current search</span>
              <span class="metric-card-icon"><?php echo app_icon('search'); ?></span>
            </div>
            <strong><?php echo h($search !== '' ? $search : 'None'); ?></strong>
            <p>Active query</p>
          </article>
          <article class="metric-card">
            <div class="metric-card-head">
              <span class="metric-card-label">Matches</span>
              <span class="metric-card-icon"><?php echo app_icon('ok'); ?></span>
            </div>
            <strong><?php echo (int) count($results); ?></strong>
            <p>Results found</p>
          </article>
        </div>
      </div>
    </section>

    <section class="surface-card">
      <div class="section-heading">
        <div>
          <h2>Search teammates</h2>
          <p>Use the same search form from the top navigation or refine the query here.</p>
        </div>
      </div>
      <?php render_flash('friend_success', 'success'); ?>
      <?php render_flash('friend_error', 'danger'); ?>
      <form method="get" action="search.php">
        <div class="field-grid field-grid--inline-action">
          <div class="field-group">
            <label for="search">Name or username</label>
            <input id="search" type="text" name="search" maxlength="50" value="<?php echo h($search); ?>" placeholder="Search by first name, last name, or username" autocomplete="off" spellcheck="false">
          </div>
          <div class="hero-actions hero-actions--flush">
            <button type="submit" class="btn btn-success"><?php echo app_icon('search'); ?> Search</button>
          </div>
        </div>
      </form>
    </section>

    <section class="surface-card">
      <div class="section-heading">
        <div>
          <h2>Search results</h2>
          <p><?php echo $search !== '' ? 'Showing results for "' . h($search) . '".' : 'Start with a search to explore the directory.'; ?></p>
        </div>
      </div>
      <?php if ($search === '') { ?>
        <div class="empty-state">
          <h3>No query yet</h3>
          <p>Search for teammates by name or username to populate this page.</p>
        </div>
      <?php } elseif (!$results) { ?>
        <div class="empty-state">
          <h3>No matches found</h3>
          <p>Try a broader name fragment or a username instead.</p>
        </div>
      <?php } else { ?>
        <div class="person-grid">
          <?php foreach ($results as $row) { ?>
            <?php
            $postedBy = trim($row['firstname'] . ' ' . $row['lastname']);
            $postedImage = resolve_image_path($row['image']);
            $friendId = (int) $row['member_id'];
            ?>
            <article class="person-card">
              <div class="person-card-head">
                <img src="<?php echo h($postedImage); ?>" alt="Search result avatar">
                <div>
                  <strong><?php echo h($postedBy); ?></strong>
                  <span>
                    @<?php echo h($row['username']); ?>
                    <?php echo member_headline($row) !== 'Internal team member' ? ' • ' . h(member_headline($row)) : ''; ?>
                    <?php echo ' • ' . h(format_presence_status($row['last_seen_at'] ?? '')); ?>
                  </span>
                </div>
              </div>
              <p class="helper-text">Add this teammate to unlock direct messaging and a more connected intranet experience.</p>
              <div class="person-actions">
                <?php if (isset($friendIds[$friendId])) { ?>
                  <span class="label-tag"><?php echo app_icon('ok'); ?> Already connected</span>
                  <a class="btn-secondary-solid" href="message.php?recipient=<?php echo $friendId; ?>"><?php echo app_icon('envelope'); ?> Message</a>
                <?php } else { ?>
                  <form method="post" action="add_friend.php">
                    <?php echo csrf_input(); ?>
                    <input type="hidden" name="my_friend_id" value="<?php echo $friendId; ?>">
                    <input type="hidden" name="return_to" value="<?php echo h($currentSearchPath); ?>">
                    <button type="submit" class="btn btn-success"><?php echo app_icon('plus-sign'); ?> Add connection</button>
                  </form>
                <?php } ?>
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
