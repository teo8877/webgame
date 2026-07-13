<?php
require_once __DIR__ . '/anti_spam.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include_once 'config.php';
include_once 'server_config.php';
global $conn, $conn1, $conn3, $conn4;

$_user = isset($_SESSION['account']) ? $_SESSION['account'] : null;

if ($_user != null) {
    $_login = "on";
    $server_current = isset($_SESSION['server']) ? intval($_SESSION['server']) : 1;
    $db_active = connect_sv($server_current);
    if (!$db_active) $db_active = $conn;
    $user_arr = _fetch("SELECT * FROM account WHERE username='$_user'", $db_active);

    if (!$user_arr) {
        header("location:/?out");
        exit();
    }
    $_uid = $user_arr['id'];
    $_username = htmlspecialchars($user_arr['username']);
    $_coin = $user_arr['cash'];
    $_vnd = $user_arr['cash'];
    $_tvnd = htmlspecialchars($user_arr['danap']);
    $_magioithieu = $user_arr['gioithieu'];
    $_status = $user_arr['active'];
    $_ticket = isset($user_arr['luotquay']) ? $user_arr['luotquay'] : 0;
    $_current_sv_display = $server_current;
} else {
    $_login = null;
}

if (isset($_GET['out'])) {
    session_destroy();
    header("location:/");
    exit();
}
