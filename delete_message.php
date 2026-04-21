<?php
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('message.php');
}

require_csrf_token('message.php', 'message_error');

$messageId = request_int($_POST, 'id');
$recipientId = request_int($_POST, 'recipient');
$redirectPath = $recipientId !== null ? 'message.php?recipient=' . $recipientId : 'message.php';

if ($messageId === null) {
    set_flash('message_error', 'The message could not be identified.');
    redirect($redirectPath);
}

$statement = $conn->prepare(
    'UPDATE message
     SET
       deleted_by_sender = CASE WHEN sender_id = ? THEN 1 ELSE deleted_by_sender END,
       deleted_by_receiver = CASE WHEN reciever_id = ? THEN 1 ELSE deleted_by_receiver END
     WHERE message_id = ?
       AND (reciever_id = ? OR sender_id = ?)'
);
$statement->execute(array($session_id, $session_id, $messageId, $session_id, $session_id));

if ($statement->rowCount() === 0) {
    set_flash('message_error', 'You are not allowed to delete that message.');
    redirect($redirectPath);
}

$cleanupStatement = $conn->prepare(
    'DELETE FROM message
     WHERE message_id = ?
       AND deleted_by_sender = 1
       AND deleted_by_receiver = 1'
);
$cleanupStatement->execute(array($messageId));

set_flash('message_success', 'Message hidden from your view.');
redirect($redirectPath);
