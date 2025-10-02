<?php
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
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DayDayUP | Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/img_logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"/>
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
    </div>
    
    <!-- Admin Dashboard Edit User Page Starts Here-->
    <div class="container">
        <div class="slider">
            <div class="caption__">Edit Users</div>
        </div>
    </div>

    <?php 
    
    $page_title = 'Edit a User';
    echo '<h1>Edit a User</h1>';
    
    if ((isset($_GET['id'])) && (is_numeric($_GET['id']))) {
        $id = $_GET['id'];
    } elseif ((isset($_POST['id'])) && (is_numeric($_POST['id']))) {
        $id = $_POST['id'];
    } else {
        echo '<p class="error">This page has been accessed in error.</p>';
        exit();
    }
    
    require ('mysqli_connect.php');
    
    // Handle form submission:
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        
        $errors = array();
        
        // Validate input
        $name = !empty($_POST['name']) ? mysqli_real_escape_string($dbc, trim($_POST['name'])) : $errors[] = 'You forgot to enter your name.';
        $phone = !empty($_POST['phone']) ? mysqli_real_escape_string($dbc, trim($_POST['phone'])) : $errors[] = 'You forgot to enter the phone number.';
        $email = !empty($_POST['email']) ? mysqli_real_escape_string($dbc, trim($_POST['email'])) : $errors[] = 'You forgot to enter your email address.';
        $address = !empty($_POST['address']) ? mysqli_real_escape_string($dbc, trim($_POST['address'])) : $errors[] = 'You forgot to enter the address.';
        $password = !empty($_POST['password']) ? mysqli_real_escape_string($dbc, trim($_POST['password'])) : '';
        
        if (empty($errors)) {
            
            // Check for unique email
            $q = "SELECT id FROM ddutable WHERE email='$email' AND id != $id";
            $r = @mysqli_query($dbc, $q);
            if (mysqli_num_rows($r) == 0) {
                
                // If password is provided, hash it
                $password_hash = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : '';
                
                // Update the user details
                $q = "UPDATE ddutable SET name='$name', phone='$phone', email='$email', address='$address', password='$password_hash' WHERE id=$id LIMIT 1";
                $r = @mysqli_query($dbc, $q);
                if (mysqli_affected_rows($dbc) == 1) {
                    echo '<p>The user has been edited successfully.</p>';
                } else {
                    echo '<p class="error">The user could not be edited due to a system error.</p>';
                }
                
            } else {
                echo '<p class="error">The email address has already been registered.</p>';
            }
            
        } else {
            // Show errors if validation failed
            echo '<p class="error">The following error(s) occurred:<br />';
            foreach ($errors as $msg) {
                echo " - $msg<br />\n";
            }
            echo '</p><p>Please try again.</p>';
        }
        
    }
    
    
    // Fetch user data for form:
    $q = "SELECT name, phone, age, email, address FROM ddutable WHERE id=$id";
    $r = @mysqli_query($dbc, $q);
    
    if (mysqli_num_rows($r) == 1) {
        
        $row = mysqli_fetch_array($r, MYSQLI_ASSOC);
        
        // Create the form:
        echo '<form action="edit_user.php" method="post">
            <p>Name: <input type="text" name="name" size="30" maxlength="50" value="' . $row['name'] . '" /></p>
            <p>Phone: <input type="text" name="phone" size="20" maxlength="15" value="' . $row['phone'] . '" /></p>
            <p>Age: <input type="text" name="age" size="5" maxlength="3" value="' . $row['age'] . '" /></p>
            <p>Email Address: <input type="text" name="email" size="20" maxlength="60" value="' . $row['email'] . '" /></p>
            <p>Address: <textarea name="address" rows="5" cols="40">' . $row['address'] . '</textarea></p>
            <p>Password: <input type="password" name="password" size="20" maxlength="60" placeholder="Enter the password" /></p>
            <p><input type="submit" name="submit" value="Submit" /></p>
            <input type="hidden" name="id" value="' . $id . '" />
        </form>';
        
    } else {
        echo '<p class="error">This page has been accessed in error.</p>';
    }
    
    mysqli_close($dbc);
    		
    ?>
    
    <!-- Back button to Admin Dashboard -->
    <div class="back-button-container">
        <a href="admin_dashboard.php">
            <button class="back-button">Back to Admin Dashboard</button>
        </a>
    </div>
    
    <!-- Admin Dashboard Edit User Ends Here-->
            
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
