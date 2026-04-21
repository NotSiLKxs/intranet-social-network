<?php
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('home.php');
}

require_csrf_token('home.php', 'post_error');

$postId = request_int($_POST, 'id');

if ($postId === null) {
    set_flash('post_error', 'The requested post is not valid.');
    redirect('home.php');
}

$statement = $conn->prepare('DELETE FROM post WHERE post_id = ? AND member_id = ?');
$statement->execute(array($postId, $session_id));

if ($statement->rowCount() === 0) {
    set_flash('post_error', 'You are not allowed to delete that post.');
    redirect('home.php');
}

set_flash('post_success', 'Post deleted.');
redirect('home.php');
