<?php
session_start();

if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    require('login_functions.inc.php');
    redirect_user();
} else {
    $_SESSION = array();
    session_destroy();
}

$page_title = 'Session Timeout!';
echo '<script>setTimeout(function(){ window.location.href = "sign_in.php"; }, 2000);</script>';
?>
