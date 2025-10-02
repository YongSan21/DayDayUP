<html>
<head>
<title>Create Database</title>
</head>
<body>

<?php 
$dbhost = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'daydayup';
$conn = mysqli_connect($dbhost, $dbuser, $dbpass);

// Check connection
if(!$conn) {
    die('Could not connect: ' . mysqli_error($conn));
}
echo 'Connected successfully to MySQL server<br>';

// Create Database
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if (mysqli_query($conn, $sql)) {
    echo "Database '$dbname' created successfully (or already exists).<br>";
} else {
    echo "Error creating database: " . mysqli_error($conn) . "<br>";
}

// Close connection to MySQL server for database creation
mysqli_close($conn);

// Reconnect to the database to create table
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

// Check connection
if(!$conn) {
    die('Could not connect: ' . mysqli_error($conn));
}
echo 'Connected successfully to database: ' . $dbname . '<br>';

// Create Table
$sql = "CREATE TABLE IF NOT EXISTS ddutable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(20) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    age INT(11) NOT NULL,
    email VARCHAR(40) NOT NULL,
    address VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    registration_date DATETIME NOT NULL
)";
if (mysqli_query($conn, $sql)) {
    echo "Table 'ddutable' created successfully (or already exists).<br>";
} else {
    echo "Error creating table: " . mysqli_error($conn) . "<br>";
}

// Sorting
$sql = "SELECT * FROM ddutable ORDER BY id";
if ($result = mysqli_query($conn, $sql)) {
    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Name</th></tr>";
        while ($row = mysqli_fetch_array($result)) {
            echo "<tr><td>" . $row['id'] . "</td><td>" . $row['name'] . "</td></tr>";
        }
        echo "</table>";
        mysqli_free_result($result);
    } else {
        echo "No records found.<br>";
    }
} else {
    echo "ERROR: Could not execute $sql. " . mysqli_error($conn) . "<br>";
}

// Close the database connection
mysqli_close($conn);
?>

</body>
</html>
