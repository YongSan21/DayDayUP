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
    <title>DayDayUP | Contact Us</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="contact_us.css">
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
	
	<!--Contact Us Page Starts Here -->
	<div class="container">
        <div class="slider">
                <div class="caption__">Contact Us</div>
                <div class ="contact_us">Free to get in touch with us if you have any questions or suggestions!</div>
        </div>
     </div>
     
     <div class="contact_us-content">
     	<div class="contact-information">
     		<div class="contact-section">
     			<h3>DayDayUP</h3>
     			<p><i class="fa fa-map-marker fa-lg"></i> Address</p>
     			<address>No.5, Jalan Universiti,</address>
     			<address>Bandar Sunway,</address>
     			<address>47500 Selangor Darul Ehasan</address>
     			<address>Malaysia</address>
     		</div>
     		
     		<div class="contact-section">
     			<h3>DayDayUP Office Hours</h3>
     			<p><strong>Working time</strong></p>
     			<p>Monday - Friday<br>10.00am - 5.00pm</p>
     			<p>Saturday<br>10.00am  - 3.00pm</p>
     			<p>Sunday<br>Closed</p>
     		</div>
     	</div>
     		
     	<div class="right-section">
     		<div class="map">
     			<iframe 
     				src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31872.821334772845!2d101.5657321743164!3d3.067226700000009!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc4c8f5912644b%3A0x77612fa0225cad69!2z5Y-M5aiB5aSn5a2m!5e0!3m2!1szh-CN!2smy!4v1732542161972!5m2!1szh-CN!2smy" 
     				width="500" 
     				height="350" 
     				style="border:0;" 
     				allowfullscreen="" 
     				loading="lazy" 
     				referrerpolicy="no-referrer-when-downgrade">
     			</iframe>
     		</div>
     			
     		<div class="whatsapp">
     			<img class="whatsapp_image" src="images/img_whatsapp.png" alt="whatsapp">
     			<p>Chat with us at WhatsApp!</p>
     			<p>012-7491 8622</p>
     		</div>
     	</div>
     </div>
     <!--Contact Us Page Ends Here -->
     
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
     