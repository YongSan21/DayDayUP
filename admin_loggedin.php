<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    require('admin_login_functions.inc.php');
    redirect_user();
}

$dbc = mysqli_connect("localhost", "root", "", "daydayup") OR die('Could not connect to MySQL: ' . mysqli_connect_error());

$query = "SELECT * FROM admin WHERE admin_id = ?";
$stmt = $dbc->prepare($query);
$stmt->bind_param("i", $_SESSION['admin_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result && mysqli_num_rows($result) == 1) {
    $user_data = $result->fetch_assoc();
} else {
    echo "Error retrieving user data.";
    exit();
}

mysqli_close($dbc);

$page_title = 'Signed In!';
echo "<h1>Signed In!</h1>";
echo "<p>Welcome, {$user_data['role']}, {$user_data['admin_name']}!</p>";

echo '<script>setTimeout(function(){ window.location.href = "admin_dashboard.php"; }, 2000);</script>';
?>
