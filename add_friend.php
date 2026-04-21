<?php
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('friends.php');
}

$returnPath = sanitize_return_path($_POST['return_to'] ?? '', 'friends.php');
require_csrf_token($returnPath, 'friend_error');

$friendId = request_int($_POST, 'my_friend_id');

if ($friendId === null) {
    set_flash('friend_error', 'A valid teammate was not provided.');
    redirect($returnPath);
}

if ($friendId === (int) $session_id) {
    set_flash('friend_error', 'You cannot add yourself to your own network.');
    redirect($returnPath);
}

$friend = fetch_member_by_id($conn, $friendId);

if (!$friend) {
    set_flash('friend_error', 'The selected teammate does not exist.');
    redirect($returnPath);
}

if (are_friends($conn, $session_id, $friendId)) {
    set_flash('friend_error', 'That teammate is already in your network.');
    redirect($returnPath);
}

list($memberA, $memberB) = sort_friend_pair($session_id, $friendId);
$statement = $conn->prepare('INSERT INTO friends (my_id, my_friend_id) VALUES (?, ?)');
$statement->execute(array($memberA, $memberB));

set_flash('friend_success', 'Connection added successfully.');
redirect($returnPath);
