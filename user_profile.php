<?php
session_start();

session_start();
$session_timeout = 3600;

if (isset($_SESSION['login_time'])){
    if (time() - $_SESSION['login_time'] > $session_timeout){
        session_unset();
        session_destroy();
        header("Location: sign_in.php");
        exit();
    }
}

$_SESSION['login_time'] = time();


$user_id = $_SESSION['user_id'];

// Database connection
$dbhost = 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'daydayup';
$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

// Check connection
if(!$conn) {
    die('Could not connect: ' . mysqli_error($conn));
}

// Fetch user data from the database
$sql = "SELECT * FROM ddutable WHERE id = '$user_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // Fetch data for the signed-in user
    $user_data = mysqli_fetch_assoc($result);
} else {
    echo "User not found.";
    exit;
}

// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DayDayUP | My Profile</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="sign_in.css">
    <link rel="icon" href="images/img_logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="script.js" defer></script>
    <script src="nav.js"></script>
    <script src="session_timeout.js" defer></script>
</head>

<body>
    <div class="site-header sticky">
        <a href="home.php">
            <img class="logo" src="images/img_logo.png" alt="logo">
        </a>
        
        <nav class="menu">
            <a href="about_us.php">About Us</a>
            <a href="what_we_do.php">What We Do</a>
            <a href="donation.php">Donation</a>
            <a href="get_involved.php">Get Involved</a>
            <a href="faq.php">FAQ</a>
            <a href="contact_us.php">Contact Us</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="user_profile.php" class="profile">My Profile</a>
                <a href="logout.php" class="logout">Sign Out</a>
           	<?php elseif(isset($_SESSION['admin_id'])): ?>
            	<a href="admin_dashboard.php" class="profile">Admin</a>
                <a href="admin_logout.php" class="logout">Sign Out</a>
            <?php else: ?>
                <a href="sign_in.php" class="sign-in">Sign In</a>
                <a href="register_page.php" class="register">Register</a>
            <?php endif; ?>
        </nav>
    </div>

    <div class="dropdown-menu">
    	<a style="font-size: large;" href="javascript:void(0);" class="icon" onclick="toggleMenu()">&#9776;</a>
    		<div class="dropdown-list" id="Dropdown">
    			<a class="dropdownMenu" href="about_us.php">About Us</a>
				<a class="dropdownMenu" href="what_we_do.php">What We Do</a>
				<a class="dropdownMenu" href="donation.php">Donation</a>
				<a class="dropdownMenu" href="get_involved.php">Get Involved</a>
				<a class="dropdownMenu" href="faq.php">FAQ</a>
				<a class="dropdownMenu" href="contact_us.php">Contact Us</a>
				<?php if(isset($_SESSION['user_id'])): ?>
    				<a class="dropdownMenu" class="profile" href="user_profile.php">My Profile</a>
    				<a class="dropdownMenu" class="logout" href="logout.php">Sign Out</a>
    			<?php elseif(isset($_SESSION['admin_id'])): ?>
    				<a class="dropdownMenu" class="profile" href="admin_dashboard.php">Admin</a>
    				<a class="dropdownMenu" class="logout" href="logout.php">Sign Out</a>
    			<?php else: ?>
    				<a class="dropdownMenu" class="sign-in" href="sign_in.php">Sign In</a>
    				<a class="dropdownMenu" class="register" href="register_page.php">Register</a>
    			<?php endif; ?>
			</div>
	</div>
    
    <!--User Profile Page Starts Here-->
    <div class="container">
        <div class="slider">
            <div class="caption__">My Profile</div>
        </div>
    </div>
    
    <div class="form-container">
        <form action="update_profile.php" method="POST">
    		<div class="form-group">
        		<label for="name">Name</label>
        		<input type="text" id="name" name="name" value="<?php echo $user_data['name']; ?>" required>
   			</div>
    
    		<div class="form-group">
            	<label for="phone">Phone number</label>
            	<input type="tel" id="phone" name="phone_number" value="<?php echo $user_data['phone']; ?>" required pattern="[0-9]{3}-[0-9]{7}">
        	</div>
    
            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" id="age" name="age" value="<?php echo $user_data['age']; ?>" required>
            </div>
    
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo $user_data['email']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" rows="4" required><?php echo $user_data['address']; ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter new password">
            </div>
            
            <div class="form-group">
                <label for="confirm-password">Confirm password</label>
                <input type="password" id="confirm-password" name="confirm_password">
            </div>
        
            <button type="submit">Update Profile</button>
        </form>
    </div>
    <!--User Profile Page Ends Here-->
    
    <div class="footer">
        <div class="daydayup">
            <img class="footer_logo" src="images/img_logo.png" alt="logo">
            <p>DayDayUP has been established since 2024 to end hunger and malnutrition among students in underserved communities</p>
        </div>
        
        <div class="contact_details">
            <h3>Contact Us</h3>
            <p><i class="fa fa-map-marker fa-lg"></i>No. 5, Jalan Universiti, Bandar Sunway, 47500 Selangor Darul Ehsan, Malaysia</p>
            <p><i class="fa fa-phone fa-lg"></i>+6(03)7491 8622</p>
            <p><i class="fa fa-envelope-o"></i>daydayup@gmail.com</p>
        </div>
        <button onclick="topFunction()" id="backBtn" title="Go to top">↑</button>
    </div>
    
</body>
</html>
