<html>
<head>
<title>Add Admin User</title>
</head>
<body>

<?php 
$dbhost = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'daydayup';

// Connect to MySQL server
$conn = mysqli_connect($dbhost, $dbuser, $dbpass);

// Check connection
if(!$conn) {
    die('Could not connect: ' . mysqli_error($conn));
}
echo 'Connected successfully to MySQL server<br>';

// Connect to the database
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

// Check connection
if(!$conn) {
    die('Could not connect: ' . mysqli_error($conn));
}
echo 'Connected successfully to database: ' . $dbname . '<br>';

// Prepare admin data
$admin_name = 'Lim Yong San';
$email = 'limyongsan8@gmail.com';
$password = password_hash('limyongsan8', PASSWORD_DEFAULT);
$role = 'Super Admin';

// Insert admin into the table
$sql = "INSERT INTO admin (admin_name, email, password, role) VALUES ('$admin_name', '$email', '$password', '$role')";
if (mysqli_query($conn, $sql)) {
    echo "Admin user added successfully.<br>";
} else {
    echo "Error adding admin: " . mysqli_error($conn) . "<br>";
}

// Close the database connection
mysqli_close($conn);
?>

</body>
</html>
