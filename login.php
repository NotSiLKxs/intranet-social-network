<?php
require_once __DIR__ . '/app.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php#tologin');
}

require_csrf_token('index.php#tologin', 'auth_error');

$username = normalize_text($_POST['username'] ?? '', 30);
$password = (string) ($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    set_flash('auth_error', 'Enter both your username and password.');
    redirect('index.php#tologin');
}

$member = fetch_member_by_username($conn, $username);

if (!$member || !verify_member_password($conn, $member, $password)) {
    set_flash('auth_error', 'Incorrect credentials.');
    redirect('index.php#tologin');
}

session_regenerate_id(true);
$_SESSION['id'] = (int) $member['member_id'];
unset($_SESSION['csrf_token']);
redirect('home.php');
