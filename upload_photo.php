<?php
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('photos.php');
}

require_csrf_token('photos.php', 'photo_error');

if (!isset($_FILES['image'])) {
    set_flash('photo_error', 'Choose an image before uploading.');
    redirect('photos.php');
}

$upload = store_uploaded_image($_FILES['image'], 'upload');

if (isset($upload['error'])) {
    set_flash('photo_error', $upload['error']);
    redirect('photos.php');
}

$statement = $conn->prepare('INSERT INTO photos (location, member_id) VALUES (?, ?)');
$statement->execute(array($upload['path'], $session_id));

set_flash('photo_success', 'Photo uploaded successfully.');
redirect('photos.php');
