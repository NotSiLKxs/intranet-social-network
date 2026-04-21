<?php
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('change_pic.php');
}

require_csrf_token('change_pic.php', 'picture_error');

if (!isset($_FILES['image'])) {
    set_flash('picture_error', 'Choose an image before uploading.');
    redirect('change_pic.php');
}

$upload = store_uploaded_image($_FILES['image'], 'images/profiles');

if (isset($upload['error'])) {
    set_flash('picture_error', $upload['error']);
    redirect('change_pic.php');
}

$newPath = $upload['path'];
$previousImage = $user_row['image'];
$statement = $conn->prepare('UPDATE members SET image = ? WHERE member_id = ?');
$statement->execute(array($newPath, $session_id));
delete_local_upload($previousImage);

set_flash('picture_success', 'Profile photo updated.');
redirect('change_pic.php');
