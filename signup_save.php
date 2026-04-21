<?php
require_once __DIR__ . '/app.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php#toregister');
}

require_csrf_token('index.php#toregister', 'register_error');

$username = normalize_text($_POST['username'] ?? '', 30);
$password = (string) ($_POST['password'] ?? '');
$firstname = normalize_text($_POST['firstname'] ?? '', 100);
$lastname = normalize_text($_POST['lastname'] ?? '', 100);
$gender = normalize_gender(normalize_text($_POST['gender'] ?? '', 20));

if (!is_valid_username($username)) {
    set_flash('register_error', 'Usernames must be 3 to 30 characters and may only include letters, numbers, periods, dashes, or underscores.');
    redirect('index.php#toregister');
}

if (strlen($password) < 8) {
    set_flash('register_error', 'Passwords must contain at least 8 characters.');
    redirect('index.php#toregister');
}

if ($firstname === '' || $lastname === '') {
    set_flash('register_error', 'First name and last name are required.');
    redirect('index.php#toregister');
}

if (!is_valid_gender($gender)) {
    set_flash('register_error', 'Select a valid gender option.');
    redirect('index.php#toregister');
}

if (fetch_member_by_username($conn, $username)) {
    set_flash('register_error', 'That username is already in use.');
    redirect('index.php#toregister');
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$statement = $conn->prepare(
    'INSERT INTO members (username, password, firstname, lastname, gender, image)
     VALUES (?, ?, ?, ?, ?, ?)'
);
$statement->execute(
    array(
        $username,
        $passwordHash,
        $firstname,
        $lastname,
        $gender,
        DEFAULT_PROFILE_IMAGE,
    )
);

set_flash('register_success', 'Account created. You can sign in now.');
redirect('index.php#tologin');
