<?php
require_once __DIR__ . '/app.php';
require_once __DIR__ . '/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('edit_profile.php');
}

require_csrf_token('edit_profile.php', 'profile_error');

$usernameValue = normalize_text($_POST['username'] ?? '', 30);
$firstname = normalize_text($_POST['firstname'] ?? '', 100);
$lastname = normalize_text($_POST['lastname'] ?? '', 100);
$gender = normalize_gender(normalize_text($_POST['gender'] ?? '', 20));
$address = normalize_text($_POST['address'] ?? '', 100);
$email = normalize_email($_POST['email'] ?? '', 100);
$birthdate = normalize_birthdate($_POST['birthdate'] ?? '');
$mobile = normalize_phone($_POST['mobile'] ?? '', 32);
$status = normalize_text($_POST['status'] ?? '', 100);
$work = normalize_text($_POST['work'] ?? '', 100);

if (!is_valid_username($usernameValue)) {
    set_flash('profile_error', 'Usernames must be 3 to 30 characters and may only include letters, numbers, periods, dashes, or underscores.');
    redirect('edit_profile.php');
}

if ($firstname === '' || $lastname === '') {
    set_flash('profile_error', 'First name and last name are required.');
    redirect('edit_profile.php');
}

if (!is_valid_gender($gender)) {
    set_flash('profile_error', 'Select a valid gender option.');
    redirect('edit_profile.php');
}

if ($email !== '' && !is_valid_email($email)) {
    set_flash('profile_error', 'Enter a valid email address or leave the field blank.');
    redirect('edit_profile.php');
}

if ($birthdate === null) {
    set_flash('profile_error', 'Choose a valid birth date that is not in the future.');
    redirect('edit_profile.php');
}

if ($mobile !== '' && !is_valid_phone($mobile)) {
    set_flash('profile_error', 'Enter a valid phone number or leave the mobile field blank.');
    redirect('edit_profile.php');
}

$existingMember = fetch_member_by_username($conn, $usernameValue);

if ($existingMember && (int) $existingMember['member_id'] !== (int) $session_id) {
    set_flash('profile_error', 'That username is already in use.');
    redirect('edit_profile.php');
}

$statement = $conn->prepare(
    'UPDATE members
     SET username = ?, firstname = ?, lastname = ?, gender = ?, address = ?,
         email = ?, birthdate = ?, mobile = ?, status = ?, work = ?
     WHERE member_id = ?'
);
$statement->execute(
    array(
        $usernameValue,
        $firstname,
        $lastname,
        $gender,
        $address,
        $email,
        $birthdate,
        $mobile,
        $status,
        $work,
        $session_id,
    )
);

set_flash('profile_success', 'Profile updated successfully.');
redirect('profile.php');
