<?php
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('friends.php');
}

require_csrf_token('friends.php', 'friend_error');

$friendId = request_int($_POST, 'friend_id');

if ($friendId === null) {
    set_flash('friend_error', 'The connection could not be identified.');
    redirect('friends.php');
}

$statement = $conn->prepare(
    'DELETE FROM friends
     WHERE (my_id = ? AND my_friend_id = ?)
        OR (my_id = ? AND my_friend_id = ?)'
);
$statement->execute(array($session_id, $friendId, $friendId, $session_id));

if ($statement->rowCount() === 0) {
    set_flash('friend_error', 'You are not allowed to remove that connection.');
    redirect('friends.php');
}

set_flash('friend_success', 'Connection removed.');
redirect('friends.php');
