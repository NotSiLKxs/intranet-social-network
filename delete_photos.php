<?php
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('photos.php');
}

require_csrf_token('photos.php', 'photo_error');

$photoId = request_int($_POST, 'id');

if ($photoId === null) {
    set_flash('photo_error', 'The photo could not be identified.');
    redirect('photos.php');
}

$statement = $conn->prepare('SELECT location FROM photos WHERE photos_id = ? AND member_id = ? LIMIT 1');
$statement->execute(array($photoId, $session_id));
$photo = $statement->fetch();

if (!$photo) {
    set_flash('photo_error', 'You are not allowed to delete that photo.');
    redirect('photos.php');
}

$deleteStatement = $conn->prepare('DELETE FROM photos WHERE photos_id = ? AND member_id = ?');
$deleteStatement->execute(array($photoId, $session_id));
delete_local_upload($photo['location']);

set_flash('photo_success', 'Photo deleted.');
redirect('photos.php');
