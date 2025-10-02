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
    <title>DayDayUP | About Us</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="about_us.css">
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
    
    <!-- About Us Page Starts Here-->
    <div class="container">
        <div class="slider">
            <div class="caption__">About Us</div>
        </div>
    </div>
    
    <div class="about-container">
        <div class="section">
            <img src="images/img_logo.png" alt="History" class="history-photo">
            <div class="section-content">
                <h2>History</h2>
                <p>DayDayUP was founded with the mission to combat student hunger by providing nutritious meals to children in need. Our early stages, we focused on building strong partnerships with local farms to 
                secure fresh ingredients for meal preparation. By sourcing surplus produce and ingredients from these farms, we aim to reduce food waste while ensuring that every meal is healthy and balanced.</p>
                <p>As part of our efforts, we also established collaborations with schools to directly reach students and raise awareness about the importance of proper nutrition.</p>
                <p>Though we are a newly established organization, DayDayUP is determined to make a meaningful and lasting impact by addressing hunger at its root and supporting the well-being of students and 
                their communities.</p>
            </div>
        </div>
        
        <div class="section">
            <img src="images/img_team.png" alt="Our Team Photo" class="team-photo">
            <div class="section-content">
                <h2>Our Team</h2>
                <p>DayDayUP is led by a passionate team dedicated to ending student hunger and improving children's access to nutritious meals. Since our founding, our committed team has worked tirelessly to expand 
                our services, to grow from a small initiative to a comprehensive program that includes meal preparation, food distribution, educational campaigns and partnerships with local farms and schools.</p>
            </div>
        </div>
        
        <div class="section">
            <img src="images/img_partners.png" alt="Partnership Event Photo" class="partners-photo">
            <div class="section-content">
                <h2>Partners</h2>
                <p>DayDayUP's mission to end student hunger is strengthened by the valuable partnerships we have established with local farms and schools. Through these collaborations, we are able to source 
                fresh ingredients, prepare nutritious meals, and directly reach students in need, ensuring that our efforts have a meaningful and lasting impact on communities across the country.</p>
            </div>
        </div>
    </div>
    <!-- About Us Page Ends Here-->
            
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
