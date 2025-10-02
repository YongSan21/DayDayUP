<html>
<head>
<title>Create Admin Table</title>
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

// Create Admin Table
$sql = "CREATE TABLE IF NOT EXISTS admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    admin_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'admin',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";
if (mysqli_query($conn, $sql)) {
    echo "Table 'admin' created successfully (or already exists).<br>";
} else {
    echo "Error creating table: " . mysqli_error($conn) . "<br>";
}

// Close the database connection
mysqli_close($conn);
?>

</body>
</html>
