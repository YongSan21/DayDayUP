<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    require('admin_login_functions.inc.php');
    redirect_user();
} else {
    $_SESSION = array();
    session_destroy();
}

$page_title = 'Signed Out!';
echo "<h1>Signed Out!</h1>";
echo "<p>You have successfully signed out.</p>";
echo '<script>setTimeout(function(){ window.location.href = "sign_in.php"; }, 2000);</script>';
?>
