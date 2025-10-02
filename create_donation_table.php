<html>
<head>
<title>Create Donation Table</title>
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

// Create Donation Table
$sql = "CREATE TABLE IF NOT EXISTS donation (
    donation_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(40) NOT NULL,
    donation_amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('credit_card', 'debit_card', 'tng') NOT NULL,
    donation_date DATETIME NOT NULL
)";
if (mysqli_query($conn, $sql)) {
    echo "Table 'donation' created successfully (or already exists).<br>";
} else {
    echo "Error creating table: " . mysqli_error($conn) . "<br>";
}

// Close the database connection
mysqli_close($conn);
?>

</body>
</html>
