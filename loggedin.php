<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    require('login_functions.inc.php');
    redirect_user();
}

$dbc = mysqli_connect("localhost", "root", "", "daydayup") OR die('Could not connect to MySQL: ' . mysqli_connect_error());

$query = "SELECT * FROM ddutable WHERE id = {$_SESSION['user_id']}";
$result = mysqli_query($dbc, $query);
if ($result && mysqli_num_rows($result) == 1) {
    $user_data = mysqli_fetch_array($result, MYSQLI_ASSOC);
} else {
    echo "Error retrieving user data.";
    exit();
}

mysqli_close($dbc);

// Set the page title:
$page_title = 'Signed In!';
echo "<h1>Signed In!</h1>";
echo "<p>Welcome, {$user_data['name']}!</p>";
echo '<script>setTimeout(function(){ window.location.href = "user_profile.php"; }, 2000);</script>';
?>

