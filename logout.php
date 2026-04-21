<?php
require_once __DIR__ . '/app.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('home.php');
}

require_csrf_token('home.php', 'auth_error');

session_unset();
session_destroy();
redirect('index.php');
