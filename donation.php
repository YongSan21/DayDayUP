<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>
        alert('You need to sign in before accessing the donation page.');
        window.location.href = 'sign_in.php';
    </script>";
    exit();
}

// Session timeout logic
$session_timeout = 3600;
if (isset($_SESSION['login_time'])) {
    if (time() - $_SESSION['login_time'] > $session_timeout) {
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
    <title>DayDayUP | Donation</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="donation.css">
    <link rel="stylesheet" href="sign_in.css">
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
	
	<!--Donation Page Starts Here-->
    <div class="container">
        <div class="slider">
                <div class="caption__">Donation</div>
                <div class ="sub-text">As a non-profit organization, DayDayUP relies heavily on the generosity and support of the public. Every donation you 
                contribute plays a crucial role in helping us continue our mission, and we deeply value and appreciate your generosity.</div>
        </div>
     </div>
     
     <div class="form-container">
     	<form id="donationForm" action="donation_function.php" method="POST">
	     	<div class="form-group">
	     		<label for="name">Name</label>
	     		<input type="text" id="name" name="name" placeholder="Enter name" required>
	     	</div>
	     	
	     	<div class="form-group">
	     		<label for="phone">Phone number</label>
	     		<input type="tel" id="phone" name="phone_number" placeholder="01X-XXXXXXX" required pattern="[0-9]{3}-[0-9]{7}">
	     	</div>
	     	
	     	
	     	<div class="form-group">
	     		<label for="email">Email</label>
	     		<input type="email" id="email" name="email" placeholder="Enter email" required>
	     	</div>
	     	 	
	     	<div class="form-group">
	     		<label for="donation_amount">Donation amount</label>
	     		<input type="number" id="donation_amount" name="donation_amount" placeholder="Enter donation amount" required>
	     	</div>
	     	
	     	<div class="form-group">
	     		<label for="payment_method">Payment method</label>
	     		<select id="payment_method" name="payment_method" required>
	     			<option value="">Select a payment method</option>
	     			<option value="credit_card">Credit Card</option>
	     			<option value="debit_card">Debit Card</option>
	     			<option value="tng">TNG eWallet</option>
	     		</select>
	     	</div>
	     	
	     	<div class="form-group">
                <button type="submit" onclick="checkLoginStatus(event)">Submit</button>
	     	</div>
     </form>
     </div>
     <!--Donation Page Ends Here-->
     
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
