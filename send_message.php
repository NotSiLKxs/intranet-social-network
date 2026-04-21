<?php
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('message.php');
}

require_csrf_token('message.php', 'message_error');

$friendId = request_int($_POST, 'friend_id');
$message = trim((string) ($_POST['my_message'] ?? ''));
$redirectPath = 'message.php';

if ($friendId === null || $message === '') {
    set_flash('message_error', 'Choose a teammate and write a message first.');
    redirect('message.php');
}

$redirectPath = 'message.php?recipient=' . $friendId;

if (!are_friends($conn, $session_id, $friendId)) {
    set_flash('message_error', 'You can only message teammates in your network.');
    redirect($redirectPath);
}

$message = truncate_text($message, 1000);
$statement = $conn->prepare(
    'INSERT INTO message (reciever_id, content, date_sended, sender_id)
     VALUES (?, ?, NOW(), ?)'
);
$statement->execute(array($friendId, $message, $session_id));

set_flash('message_success', 'Message sent.');
redirect($redirectPath);
