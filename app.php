<?php

if (!ob_get_level()) {
    ob_start();
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/dbcon.php';

if (!defined('DEFAULT_PROFILE_IMAGE')) {
    define('DEFAULT_PROFILE_IMAGE', 'images/default-avatar.svg');
}

if (!defined('DEFAULT_GALLERY_IMAGE')) {
    define('DEFAULT_GALLERY_IMAGE', 'images/gallery-placeholder.svg');
}

if (!defined('APP_ASSET_VERSION')) {
    define('APP_ASSET_VERSION', '20260420l');
}

function redirect($path)
{
    header('Location: ' . $path);
    exit;
}

function asset_url($path)
{
    return $path . '?v=' . rawurlencode(APP_ASSET_VERSION);
}

function current_page()
{
    return basename($_SERVER['PHP_SELF'] ?? '', '.php');
}

function is_active_page($page)
{
    return current_page() === $page;
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        if (function_exists('random_bytes')) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } else {
            $_SESSION['csrf_token'] = sha1(uniqid((string) mt_rand(), true));
        }
    }

    return $_SESSION['csrf_token'];
}

function csrf_input()
{
    return '<input type="hidden" name="_token" value="' . h(csrf_token()) . '">';
}

function require_csrf_token($redirectPath, $flashKey, $message = 'Your session expired. Please try again.')
{
    $submittedToken = (string) ($_POST['_token'] ?? '');
    $sessionToken = (string) ($_SESSION['csrf_token'] ?? '');

    if ($submittedToken === '' || $sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
        set_flash($flashKey, $message);
        redirect($redirectPath);
    }
}

function app_icon($name, $class = '')
{
    $icons = array(
        'home' => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/>',
        'user' => '<circle cx="12" cy="8" r="3.5"/><path d="M5 20a7 7 0 0 1 14 0"/>',
        'picture' => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="1.5"/><path d="m21 15-4.5-4.5L8 19"/>',
        'group' => '<circle cx="9" cy="8.5" r="3"/><circle cx="16.5" cy="9.5" r="2.5"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0"/><path d="M14 19a4.5 4.5 0 0 1 7 0"/>',
        'envelope' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
        'signout' => '<path d="M9 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4"/><path d="M16 16l5-4-5-4"/><path d="M21 12H9"/>',
        'share' => '<circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="m8.2 11 7.6-4.2"/><path d="m8.2 13 7.6 4.2"/>',
        'angle-right' => '<path d="m9 6 6 6-6 6"/>',
        'angle-left' => '<path d="m15 6-6 6 6 6"/>',
        'camera' => '<path d="M5 8h3l1.5-2h5L16 8h3a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2Z"/><circle cx="12" cy="13" r="3.5"/>',
        'save' => '<path d="M5 4h11l3 3v13H5z"/><path d="M9 4v5h6V4"/><path d="M9 20v-6h6v6"/>',
        'search' => '<circle cx="11" cy="11" r="6"/><path d="m20 20-4.2-4.2"/>',
        'trash' => '<path d="M4 7h16"/><path d="M9 3h6l1 2H8l1-2Z"/><path d="M7 7v13h10V7"/><path d="M10 11v5"/><path d="M14 11v5"/>',
        'remove' => '<path d="M6 6 18 18"/><path d="M18 6 6 18"/>',
        'upload' => '<path d="M12 16V5"/><path d="m7 10 5-5 5 5"/><path d="M4 19h16"/>',
        'shield' => '<path d="M12 3 5 6v5c0 4.5 2.6 8.2 7 10 4.4-1.8 7-5.5 7-10V6l-7-3Z"/>',
        'comments' => '<path d="M4 6h16v10H9l-5 4V6Z"/><path d="M8 10h8"/><path d="M8 13h5"/>',
        'sitemap' => '<path d="M12 4v5"/><path d="M6 9h12"/><rect x="3" y="11" width="6" height="4" rx="1"/><rect x="15" y="11" width="6" height="4" rx="1"/><rect x="9" y="17" width="6" height="4" rx="1"/>',
        'ok' => '<path d="m5 12 4 4L19 6"/>',
        'plus-sign' => '<circle cx="12" cy="12" r="9"/><path d="M12 8v8"/><path d="M8 12h8"/>',
        'pencil' => '<path d="m4 20 4.5-1 9.7-9.7-3.5-3.5L5 15.5 4 20Z"/><path d="m13.5 6.5 3.5 3.5"/>',
        'envelope-alt' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
        'ok-circle' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/>',
    );

    if (!isset($icons[$name])) {
        return '';
    }

    $classAttribute = trim('app-icon ' . $class);

    return '<svg class="' . h($classAttribute) . '" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">' . $icons[$name] . '</svg>';
}

function truncate_text($value, $maxLength)
{
    if ($maxLength === null) {
        return (string) $value;
    }

    if (function_exists('mb_substr')) {
        return mb_substr((string) $value, 0, $maxLength);
    }

    return substr((string) $value, 0, $maxLength);
}

function normalize_text($value, $maxLength = null)
{
    $value = trim((string) $value);
    $value = preg_replace('/\s+/', ' ', $value);

    return truncate_text($value, $maxLength);
}

function normalize_email($value, $maxLength = 100)
{
    $value = normalize_text($value, $maxLength);

    if ($value === '') {
        return '';
    }

    if (function_exists('mb_strtolower')) {
        return mb_strtolower($value, 'UTF-8');
    }

    return strtolower($value);
}

function is_valid_email($value)
{
    return filter_var((string) $value, FILTER_VALIDATE_EMAIL) !== false;
}

function normalize_phone($value, $maxLength = 32)
{
    $value = trim((string) $value);
    $value = preg_replace('/[^0-9+().\-\s]/', '', $value);
    $value = preg_replace('/\s+/', ' ', $value);

    return truncate_text($value, $maxLength);
}

function is_valid_phone($value)
{
    return (bool) preg_match('/^[0-9+().\-\s]{7,32}$/', (string) $value);
}

function normalize_birthdate($value)
{
    $value = trim((string) $value);

    if ($value === '') {
        return '';
    }

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1) {
        $birthdate = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errors = DateTimeImmutable::getLastErrors();

        if (
            !$birthdate ||
            ($errors !== false && (!empty($errors['warning_count']) || !empty($errors['error_count'])))
        ) {
            return null;
        }
    } else {
        $birthdate = date_create_immutable($value);
    }

    if (!$birthdate) {
        return null;
    }

    $normalized = $birthdate->format('Y-m-d');

    if ($normalized < '1900-01-01' || $normalized > date('Y-m-d')) {
        return null;
    }

    return $normalized;
}

function birthdate_form_value($value)
{
    $normalized = normalize_birthdate($value);

    if ($normalized === null) {
        return '';
    }

    return $normalized;
}

function display_birthdate($value)
{
    $original = trim((string) $value);

    if ($original === '') {
        return '';
    }

    $normalized = normalize_birthdate($original);

    if ($normalized === null) {
        return $original;
    }

    $birthdate = date_create_immutable($normalized);

    return $birthdate ? $birthdate->format('F j, Y') : $original;
}

function format_datetime($value)
{
    $value = trim((string) $value);

    if ($value === '') {
        return '';
    }

    $date = date_create_immutable($value);

    if (!$date) {
        return $value;
    }

    return $date->format('M j, Y \a\t g:i A');
}

function sanitize_return_path($path, $defaultPath)
{
    $path = trim((string) $path);

    if ($path === '' || strpos($path, "\r") !== false || strpos($path, "\n") !== false) {
        return $defaultPath;
    }

    if (preg_match("~^[A-Za-z0-9_.-]+\\.php(?:\\?[A-Za-z0-9\\-._~%!$&'()*+,;=:@/?]*)?(?:#[A-Za-z0-9\\-_]+)?$~", $path) !== 1) {
        return $defaultPath;
    }

    return $path;
}

function set_flash($key, $message)
{
    if (!isset($_SESSION['flash'])) {
        $_SESSION['flash'] = array();
    }

    $_SESSION['flash'][$key] = $message;
}

function pull_flash($key)
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }

    $message = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);

    return $message;
}

function render_flash($key, $type = 'info')
{
    $message = pull_flash($key);

    if ($message === null) {
        return;
    }

    echo '<div class="alert alert-' . h($type) . '" role="alert">' . h($message) . '</div>';
}

function request_int($source, $key)
{
    if (!isset($source[$key]) || $source[$key] === '') {
        return null;
    }

    $value = filter_var($source[$key], FILTER_VALIDATE_INT);

    if ($value === false) {
        return null;
    }

    return (int) $value;
}

function resolve_media_path($path, $fallbackPath = DEFAULT_PROFILE_IMAGE)
{
    $path = trim((string) $path);

    if ($path === '') {
        return $fallbackPath;
    }

    $normalizedPath = str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, ltrim($path, '/\\'));
    $absolutePath = __DIR__ . DIRECTORY_SEPARATOR . $normalizedPath;

    if (!is_file($absolutePath)) {
        return $fallbackPath;
    }

    return str_replace('\\', '/', ltrim($path, '/\\'));
}

function resolve_image_path($path)
{
    return resolve_media_path($path, DEFAULT_PROFILE_IMAGE);
}

function resolve_gallery_path($path)
{
    return resolve_media_path($path, DEFAULT_GALLERY_IMAGE);
}

function fetch_member_by_id($conn, $memberId)
{
    $statement = $conn->prepare('SELECT * FROM members WHERE member_id = ? LIMIT 1');
    $statement->execute(array($memberId));

    return $statement->fetch();
}

function fetch_member_by_username($conn, $username)
{
    $statement = $conn->prepare('SELECT * FROM members WHERE username = ? LIMIT 1');
    $statement->execute(array($username));

    return $statement->fetch();
}

function is_password_hash($value)
{
    $info = password_get_info((string) $value);

    return !empty($info['algo']);
}

function verify_member_password($conn, $member, $plainPassword)
{
    $storedPassword = (string) $member['password'];

    if (is_password_hash($storedPassword)) {
        if (!password_verify($plainPassword, $storedPassword)) {
            return false;
        }

        if (password_needs_rehash($storedPassword, PASSWORD_DEFAULT)) {
            $rehash = password_hash($plainPassword, PASSWORD_DEFAULT);
            $statement = $conn->prepare('UPDATE members SET password = ? WHERE member_id = ?');
            $statement->execute(array($rehash, $member['member_id']));
        }

        return true;
    }

    if (!hash_equals($storedPassword, (string) $plainPassword)) {
        return false;
    }

    $rehash = password_hash($plainPassword, PASSWORD_DEFAULT);
    $statement = $conn->prepare('UPDATE members SET password = ? WHERE member_id = ?');
    $statement->execute(array($rehash, $member['member_id']));

    return true;
}

function require_login()
{
    if (!isset($_SESSION['id']) || !is_numeric($_SESSION['id'])) {
        set_flash('auth_error', 'Sign in to continue.');
        redirect('index.php#tologin');
    }

    return (int) $_SESSION['id'];
}

function is_valid_username($username)
{
    return (bool) preg_match('/^[A-Za-z0-9._-]{3,30}$/', $username);
}

function is_valid_gender($gender)
{
    return in_array($gender, array('Male', 'Female', 'Other', 'Hombre', 'Mujer', 'Otro'), true);
}

function normalize_gender($gender)
{
    $map = array(
        'Hombre' => 'Male',
        'Mujer' => 'Female',
        'Otro' => 'Other',
        'Male' => 'Male',
        'Female' => 'Female',
        'Other' => 'Other',
    );

    return $map[$gender] ?? $gender;
}

function display_gender($gender)
{
    return normalize_gender((string) $gender);
}

function sort_friend_pair($memberId, $friendId)
{
    $memberId = (int) $memberId;
    $friendId = (int) $friendId;

    if ($memberId > $friendId) {
        $swap = $memberId;
        $memberId = $friendId;
        $friendId = $swap;
    }

    return array($memberId, $friendId);
}

function are_friends($conn, $memberId, $friendId)
{
    $statement = $conn->prepare(
        'SELECT 1 FROM friends
         WHERE (my_id = ? AND my_friend_id = ?)
            OR (my_id = ? AND my_friend_id = ?)
         LIMIT 1'
    );
    $statement->execute(array($memberId, $friendId, $friendId, $memberId));

    return (bool) $statement->fetchColumn();
}

function fetch_friend_ids($conn, $memberId)
{
    $statement = $conn->prepare(
        'SELECT CASE
                WHEN my_id = ? THEN my_friend_id
                ELSE my_id
            END AS friend_member_id
         FROM friends
         WHERE my_id = ? OR my_friend_id = ?'
    );
    $statement->execute(array($memberId, $memberId, $memberId));

    $friendIds = array();

    foreach ($statement->fetchAll() as $row) {
        $friendIds[(int) $row['friend_member_id']] = true;
    }

    return $friendIds;
}

function fetch_friends($conn, $memberId)
{
    $statement = $conn->prepare(
        'SELECT
            CASE WHEN f.my_id = ? THEN b.member_id ELSE a.member_id END AS friend_member_id,
            CASE WHEN f.my_id = ? THEN b.firstname ELSE a.firstname END AS firstname,
            CASE WHEN f.my_id = ? THEN b.lastname ELSE a.lastname END AS lastname,
            CASE WHEN f.my_id = ? THEN b.username ELSE a.username END AS username,
            CASE WHEN f.my_id = ? THEN b.image ELSE a.image END AS image,
            CASE WHEN f.my_id = ? THEN b.work ELSE a.work END AS work,
            CASE WHEN f.my_id = ? THEN b.status ELSE a.status END AS status,
            CASE WHEN f.my_id = ? THEN b.last_seen_at ELSE a.last_seen_at END AS last_seen_at
         FROM friends f
         INNER JOIN members a ON a.member_id = f.my_id
         INNER JOIN members b ON b.member_id = f.my_friend_id
         WHERE f.my_id = ? OR f.my_friend_id = ?
         ORDER BY firstname ASC, lastname ASC'
    );
    $statement->execute(array(
        $memberId,
        $memberId,
        $memberId,
        $memberId,
        $memberId,
        $memberId,
        $memberId,
        $memberId,
        $memberId,
        $memberId,
    ));

    return $statement->fetchAll();
}

function count_table_rows($conn, $query, $parameters)
{
    $statement = $conn->prepare($query);
    $statement->execute($parameters);

    return (int) $statement->fetchColumn();
}

function fetch_member_stats($conn, $memberId)
{
    return array(
        'posts' => count_table_rows($conn, 'SELECT COUNT(*) FROM post WHERE member_id = ?', array($memberId)),
        'photos' => count_table_rows($conn, 'SELECT COUNT(*) FROM photos WHERE member_id = ?', array($memberId)),
        'friends' => count_table_rows(
            $conn,
            'SELECT COUNT(*) FROM friends WHERE my_id = ? OR my_friend_id = ?',
            array($memberId, $memberId)
        ),
        'messages' => fetch_unread_message_count($conn, $memberId),
    );
}

function profile_completion($member)
{
    $fields = array(
        'firstname',
        'lastname',
        'gender',
        'address',
        'birthdate',
        'email',
        'mobile',
        'status',
        'work',
        'image',
    );

    $completed = 0;

    foreach ($fields as $field) {
        $value = trim((string) ($member[$field] ?? ''));

        if ($value !== '' && $value !== DEFAULT_PROFILE_IMAGE) {
            $completed++;
        }
    }

    return (int) round(($completed / count($fields)) * 100);
}

function fetch_recent_members($conn, $limit = 4, $excludeMemberId = null)
{
    $limit = max(1, (int) $limit);

    if ($excludeMemberId !== null) {
        $statement = $conn->prepare(
            'SELECT member_id, firstname, lastname, image, work, status, last_seen_at
             FROM members
             WHERE member_id <> ?
             ORDER BY member_id DESC
             LIMIT ' . $limit
        );
        $statement->execute(array($excludeMemberId));
    } else {
        $statement = $conn->query(
            'SELECT member_id, firstname, lastname, image, work, status, last_seen_at
             FROM members
             ORDER BY member_id DESC
             LIMIT ' . $limit
        );
    }

    return $statement->fetchAll();
}

function fetch_member_photo_previews($conn, $memberId, $limit = 4)
{
    $limit = max(1, (int) $limit);
    $statement = $conn->prepare(
        'SELECT photos_id, location
         FROM photos
         WHERE member_id = ?
         ORDER BY photos_id DESC
         LIMIT ' . $limit
    );
    $statement->execute(array($memberId));

    return $statement->fetchAll();
}

function member_display_name($member)
{
    return trim(($member['firstname'] ?? '') . ' ' . ($member['lastname'] ?? ''));
}

function member_headline($member)
{
    $work = trim((string) ($member['work'] ?? ''));
    $status = trim((string) ($member['status'] ?? ''));

    if ($work !== '' && $status !== '') {
        return $work . ' • ' . $status;
    }

    if ($work !== '') {
        return $work;
    }

    if ($status !== '') {
        return $status;
    }

    return 'Internal team member';
}

function generate_upload_name($extension)
{
    if (function_exists('random_bytes')) {
        return bin2hex(random_bytes(16)) . '.' . $extension;
    }

    return uniqid('upload_', true) . '.' . $extension;
}

function store_uploaded_image($file, $relativeDirectory)
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return array('error' => 'The image upload could not be completed.');
    }

    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return array('error' => 'The uploaded file is not valid.');
    }

    if (!isset($file['size']) || (int) $file['size'] > 2 * 1024 * 1024) {
        return array('error' => 'Images must be 2 MB or smaller.');
    }

    $imageInfo = getimagesize($file['tmp_name']);

    if ($imageInfo === false || !isset($imageInfo['mime'])) {
        return array('error' => 'Only valid image files are allowed.');
    }

    $mimeMap = array(
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
    );

    if (!isset($mimeMap[$imageInfo['mime']])) {
        return array('error' => 'Unsupported format. Use JPG, PNG, or GIF.');
    }

    $relativeDirectory = trim($relativeDirectory, '/\\');
    $absoluteDirectory = __DIR__ . DIRECTORY_SEPARATOR . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $relativeDirectory);

    if (!is_dir($absoluteDirectory) && !mkdir($absoluteDirectory, 0777, true) && !is_dir($absoluteDirectory)) {
        return array('error' => 'The upload directory could not be prepared.');
    }

    $fileName = generate_upload_name($mimeMap[$imageInfo['mime']]);
    $relativePath = str_replace('\\', '/', $relativeDirectory . '/' . $fileName);
    $absolutePath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

    if (!move_uploaded_file($file['tmp_name'], $absolutePath)) {
        return array('error' => 'The image could not be saved.');
    }

    return array('path' => $relativePath);
}

function delete_local_upload($relativePath)
{
    $relativePath = str_replace('\\', '/', trim((string) $relativePath));

    if ($relativePath === '' || $relativePath === DEFAULT_PROFILE_IMAGE) {
        return;
    }

    $allowedPrefixes = array('upload/', 'images/profiles/');
    $isAllowedPath = false;

    foreach ($allowedPrefixes as $prefix) {
        if (strpos($relativePath, $prefix) === 0) {
            $isAllowedPath = true;
            break;
        }
    }

    if (!$isAllowedPath) {
        return;
    }

    $absolutePath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

    if (is_file($absolutePath)) {
        unlink($absolutePath);
    }
}

function table_column_exists($conn, $tableName, $columnName)
{
    $statement = $conn->prepare(
        'SELECT 1
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = ?
           AND COLUMN_NAME = ?
         LIMIT 1'
    );
    $statement->execute(array($tableName, $columnName));

    return (bool) $statement->fetchColumn();
}

function table_column_definition($conn, $tableName, $columnName)
{
    $statement = $conn->prepare(
        'SELECT DATA_TYPE, COLUMN_TYPE
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = ?
           AND COLUMN_NAME = ?
         LIMIT 1'
    );
    $statement->execute(array($tableName, $columnName));

    return $statement->fetch();
}

function table_index_exists($conn, $tableName, $indexName)
{
    $statement = $conn->prepare(
        'SELECT 1
         FROM information_schema.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = ?
           AND INDEX_NAME = ?
         LIMIT 1'
    );
    $statement->execute(array($tableName, $indexName));

    return (bool) $statement->fetchColumn();
}

function ensure_app_schema($conn)
{
    static $checked = false;

    if ($checked) {
        return;
    }

    $checked = true;

    if (table_column_exists($conn, 'message', 'read_at') === false) {
        $conn->exec('ALTER TABLE message ADD COLUMN read_at DATETIME NULL DEFAULT NULL AFTER date_sended');
    }

    if (table_column_exists($conn, 'message', 'deleted_by_sender') === false) {
        $conn->exec('ALTER TABLE message ADD COLUMN deleted_by_sender TINYINT(1) NOT NULL DEFAULT 0 AFTER read_at');
    }

    if (table_column_exists($conn, 'message', 'deleted_by_receiver') === false) {
        $conn->exec('ALTER TABLE message ADD COLUMN deleted_by_receiver TINYINT(1) NOT NULL DEFAULT 0 AFTER deleted_by_sender');
    }

    if (table_column_exists($conn, 'members', 'last_seen_at') === false) {
        $conn->exec('ALTER TABLE members ADD COLUMN last_seen_at DATETIME NULL DEFAULT NULL AFTER created_at');
    }

    $contentDefinition = table_column_definition($conn, 'message', 'content');

    if ($contentDefinition && strtolower((string) ($contentDefinition['DATA_TYPE'] ?? '')) === 'varchar') {
        $conn->exec('ALTER TABLE message MODIFY content TEXT NOT NULL');
    }

    if (table_index_exists($conn, 'message', 'idx_message_reciever_read') === false) {
        $conn->exec('ALTER TABLE message ADD INDEX idx_message_reciever_read (reciever_id, read_at, deleted_by_receiver)');
    }

    if (table_index_exists($conn, 'members', 'idx_members_last_seen_at') === false) {
        $conn->exec('ALTER TABLE members ADD INDEX idx_members_last_seen_at (last_seen_at)');
    }
}

function fetch_unread_message_count($conn, $memberId)
{
    $statement = $conn->prepare(
        'SELECT COUNT(*)
         FROM message
         WHERE reciever_id = ?
           AND deleted_by_receiver = 0
           AND read_at IS NULL'
    );
    $statement->execute(array($memberId));

    return (int) $statement->fetchColumn();
}

function fetch_last_visible_conversation_message($conn, $memberId, $partnerId)
{
    $statement = $conn->prepare(
        'SELECT message_id, sender_id, reciever_id, content, date_sended, read_at
         FROM message
         WHERE (sender_id = ? AND reciever_id = ? AND deleted_by_sender = 0)
            OR (sender_id = ? AND reciever_id = ? AND deleted_by_receiver = 0)
         ORDER BY date_sended DESC, message_id DESC
         LIMIT 1'
    );
    $statement->execute(array($memberId, $partnerId, $partnerId, $memberId));

    return $statement->fetch();
}

function fetch_message_conversation_summaries($conn, $memberId)
{
    $statement = $conn->prepare(
        'SELECT
            CASE
                WHEN sender_id = ? THEN reciever_id
                ELSE sender_id
            END AS partner_id,
            MAX(date_sended) AS last_message_at,
            SUM(
                CASE
                    WHEN reciever_id = ?
                     AND read_at IS NULL
                     AND deleted_by_receiver = 0
                    THEN 1
                    ELSE 0
                END
            ) AS unread_count
         FROM message
         WHERE (sender_id = ? AND deleted_by_sender = 0)
            OR (reciever_id = ? AND deleted_by_receiver = 0)
         GROUP BY partner_id
         ORDER BY last_message_at DESC, partner_id DESC'
    );
    $statement->execute(array($memberId, $memberId, $memberId, $memberId));

    $summaries = array();

    foreach ($statement->fetchAll() as $row) {
        $partnerId = (int) $row['partner_id'];
        $lastMessage = fetch_last_visible_conversation_message($conn, $memberId, $partnerId);

        $summaries[$partnerId] = array(
            'partner_id' => $partnerId,
            'last_message_at' => (string) ($row['last_message_at'] ?? ''),
            'unread_count' => (int) ($row['unread_count'] ?? 0),
            'last_message' => $lastMessage,
        );
    }

    return $summaries;
}

function build_message_contacts($conn, $memberId, $friends, $conversationSummaryMap)
{
    $contactsById = array();

    foreach ($friends as $friend) {
        $friendId = (int) $friend['friend_member_id'];
        $contactsById[$friendId] = array(
            'friend_member_id' => $friendId,
            'firstname' => (string) ($friend['firstname'] ?? ''),
            'lastname' => (string) ($friend['lastname'] ?? ''),
            'username' => (string) ($friend['username'] ?? ''),
            'image' => (string) ($friend['image'] ?? ''),
            'work' => (string) ($friend['work'] ?? ''),
            'status' => (string) ($friend['status'] ?? ''),
            'last_seen_at' => (string) ($friend['last_seen_at'] ?? ''),
            'is_connected' => true,
            'has_messages' => false,
            'unread_count' => 0,
            'last_message_at' => '',
            'last_preview' => 'No messages yet',
        );
    }

    foreach ($conversationSummaryMap as $partnerId => $summary) {
        $partnerId = (int) $partnerId;

        if (!isset($contactsById[$partnerId])) {
            $member = fetch_member_by_id($conn, $partnerId);

            if (!$member) {
                continue;
            }

            $contactsById[$partnerId] = array(
                'friend_member_id' => $partnerId,
                'firstname' => (string) ($member['firstname'] ?? ''),
                'lastname' => (string) ($member['lastname'] ?? ''),
                'username' => (string) ($member['username'] ?? ''),
                'image' => (string) ($member['image'] ?? ''),
                'work' => (string) ($member['work'] ?? ''),
                'status' => (string) ($member['status'] ?? ''),
                'last_seen_at' => (string) ($member['last_seen_at'] ?? ''),
                'is_connected' => are_friends($conn, $memberId, $partnerId),
                'has_messages' => false,
                'unread_count' => 0,
                'last_message_at' => '',
                'last_preview' => 'No messages yet',
            );
        }

        $lastMessage = $summary['last_message'] ?? null;
        $lastPreview = 'No messages yet';

        if ($lastMessage) {
            $lastPreview = ((int) $lastMessage['sender_id'] === (int) $memberId ? 'You: ' : '')
                . message_preview_text($lastMessage['content'], 78);
        }

        $contactsById[$partnerId]['has_messages'] = true;
        $contactsById[$partnerId]['unread_count'] = (int) ($summary['unread_count'] ?? 0);
        $contactsById[$partnerId]['last_message_at'] = (string) ($summary['last_message_at'] ?? '');
        $contactsById[$partnerId]['last_preview'] = $lastPreview;
    }

    $contacts = array_values($contactsById);

    usort(
        $contacts,
        function ($left, $right) {
            if ($left['has_messages'] !== $right['has_messages']) {
                return $left['has_messages'] ? -1 : 1;
            }

            if ($left['last_message_at'] !== $right['last_message_at']) {
                return strcmp($right['last_message_at'], $left['last_message_at']);
            }

            $leftName = trim($left['firstname'] . ' ' . $left['lastname']);
            $rightName = trim($right['firstname'] . ' ' . $right['lastname']);

            return strcasecmp($leftName, $rightName);
        }
    );

    return $contacts;
}

function fetch_conversation_messages($conn, $memberId, $partnerId)
{
    $statement = $conn->prepare(
        'SELECT message.*
         FROM message
         WHERE (sender_id = ? AND reciever_id = ? AND deleted_by_sender = 0)
            OR (sender_id = ? AND reciever_id = ? AND deleted_by_receiver = 0)
         ORDER BY date_sended ASC, message_id ASC'
    );
    $statement->execute(array($memberId, $partnerId, $partnerId, $memberId));

    return $statement->fetchAll();
}

function mark_conversation_read($conn, $memberId, $partnerId)
{
    $statement = $conn->prepare(
        'UPDATE message
         SET read_at = NOW()
         WHERE sender_id = ?
           AND reciever_id = ?
           AND deleted_by_receiver = 0
           AND read_at IS NULL'
    );
    $statement->execute(array($partnerId, $memberId));
}

function touch_member_presence($conn, $memberId)
{
    static $touched = false;

    if ($touched) {
        return;
    }

    $touched = true;

    $lastTouch = (int) ($_SESSION['presence_touched_at'] ?? 0);
    $now = time();

    if ($lastTouch !== 0 && ($now - $lastTouch) < 60) {
        return;
    }

    $statement = $conn->prepare('UPDATE members SET last_seen_at = NOW() WHERE member_id = ?');
    $statement->execute(array($memberId));

    $_SESSION['presence_touched_at'] = $now;
}

function message_preview_text($value, $maxLength = 72)
{
    $value = normalize_text($value, $maxLength);

    if ($value === '') {
        return 'No messages yet';
    }

    return $value;
}

function format_message_timestamp_short($value)
{
    $value = trim((string) $value);

    if ($value === '') {
        return '';
    }

    $date = date_create_immutable($value);

    if (!$date) {
        return $value;
    }

    $today = new DateTimeImmutable('today');

    if ($date->format('Y-m-d') === $today->format('Y-m-d')) {
        return $date->format('g:i A');
    }

    if ($date->format('Y') === $today->format('Y')) {
        return $date->format('M j');
    }

    return $date->format('M j, Y');
}

function format_thread_date_label($value)
{
    $value = trim((string) $value);

    if ($value === '') {
        return '';
    }

    $date = date_create_immutable($value);

    if (!$date) {
        return $value;
    }

    $today = new DateTimeImmutable('today');
    $yesterday = $today->modify('-1 day');

    if ($date->format('Y-m-d') === $today->format('Y-m-d')) {
        return 'Today';
    }

    if ($date->format('Y-m-d') === $yesterday->format('Y-m-d')) {
        return 'Yesterday';
    }

    if ($date->format('Y') === $today->format('Y')) {
        return $date->format('F j');
    }

    return $date->format('F j, Y');
}

function is_member_recently_active($value, $activeWindowSeconds = 300)
{
    $value = trim((string) $value);

    if ($value === '') {
        return false;
    }

    $date = date_create_immutable($value);

    if (!$date) {
        return false;
    }

    $secondsAgo = time() - $date->getTimestamp();

    return $secondsAgo >= 0 && $secondsAgo <= $activeWindowSeconds;
}

function format_presence_status($value)
{
    $value = trim((string) $value);

    if ($value === '') {
        return 'No recent activity';
    }

    $date = date_create_immutable($value);

    if (!$date) {
        return 'No recent activity';
    }

    $secondsAgo = time() - $date->getTimestamp();

    if ($secondsAgo < 0) {
        return 'No recent activity';
    }

    if ($secondsAgo <= 300) {
        return 'Active now';
    }

    if ($secondsAgo < 3600) {
        return 'Active ' . max(1, (int) floor($secondsAgo / 60)) . ' min ago';
    }

    $today = new DateTimeImmutable('today');
    $yesterday = $today->modify('-1 day');

    if ($date->format('Y-m-d') === $today->format('Y-m-d')) {
        return 'Seen today at ' . $date->format('g:i A');
    }

    if ($date->format('Y-m-d') === $yesterday->format('Y-m-d')) {
        return 'Seen yesterday at ' . $date->format('g:i A');
    }

    if ($date->format('Y') === $today->format('Y')) {
        return 'Seen ' . $date->format('M j');
    }

    return 'Seen ' . $date->format('M j, Y');
}

ensure_app_schema($conn);
