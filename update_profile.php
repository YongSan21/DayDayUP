<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: sign_in.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Database connection
$dbhost = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'daydayup';
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

// Check connection
if (!$conn) {
    die('Could not connect: ' . mysqli_error($conn));
}

// Retrieve user data from the form
$name = mysqli_real_escape_string($conn, $_POST['name']);
$phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
$age = mysqli_real_escape_string($conn, $_POST['age']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

// Fetch current password from the database to check if the password needs updating
$sql = "SELECT password FROM ddutable WHERE id = '$user_id'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $user_data = mysqli_fetch_assoc($result);
    $current_password = $user_data['password'];
} else {
    echo "User not found.";
    exit();
}

// Password validation
if (!empty($password)) {
    if ($password !== $confirm_password) {
        echo "Passwords do not match.";
        exit();
    }
    $password = password_hash($password, PASSWORD_DEFAULT);
} else {
    $password = $current_password;
}

// Update the user information in the database
$sql_update = "UPDATE ddutable SET
                name = '$name',
                phone = '$phone_number',
                age = '$age',
                email = '$email',
                address = '$address',
                password = '$password'
                WHERE id = '$user_id'";

if (mysqli_query($conn, $sql_update)) {
    $page_title = 'Profile updated successfully!';
    echo "<h1>Profile updated successfully!</h1>";
    echo "<p>You have successfully updated your profile.</p>";
    echo '<script>setTimeout(function(){ window.location.href = "user_profile.php"; }, 2000);</script>';
    exit();
} else {
    echo "Error updating profile: " . mysqli_error($conn);
}

// Close the database connection
mysqli_close($conn);
?>
