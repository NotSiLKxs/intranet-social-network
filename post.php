<?php
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('home.php');
}

require_csrf_token('home.php', 'post_error');

$content = trim((string) ($_POST['content'] ?? ''));

if ($content === '') {
    set_flash('post_error', 'Write something before posting.');
    redirect('home.php');
}

$content = truncate_text($content, 1000);
$statement = $conn->prepare('INSERT INTO post (content, date_posted, member_id) VALUES (?, NOW(), ?)');
$statement->execute(array($content, $session_id));

set_flash('post_success', 'Post published.');
redirect('home.php');
