<?php
require_once __DIR__ . '/app.php';

$session_id = require_login();
$user_row = fetch_member_by_id($conn, $session_id);

if (!$user_row) {
    session_unset();
    session_destroy();
    set_flash('auth_error', 'Your session is no longer valid. Please sign in again.');
    redirect('index.php#tologin');
}

touch_member_presence($conn, $session_id);
$user_row['last_seen_at'] = date('Y-m-d H:i:s');

$username = trim($user_row['firstname'] . ' ' . $user_row['lastname']);
$image = resolve_image_path($user_row['image']);
?>
