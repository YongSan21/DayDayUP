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
    <title>DayDayUP | What We Do</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="what_we_do.css">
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
	
	<!--What We Do Page Starts Here -->
	<div class="container">
        <div class="slider">
                <div class="caption__">What We Do</div>
        </div>
     </div>
     
     <div class="container_wwd">
     	<div class="section">
     		<img class="wwd_image" src="images/img_cook.png" alt="Cook food for Students">
     		<div class="section-content">
     			<h2>Cook Food for Students</h2>
     			<p>DayDayUP provides fresh and nutritious meals prepared by volunteers for students who need them the most. We partner with local farms to source high-quality ingredients, ensuring that 
     			every meal contributes to the health and well-being of students. Our goal is to fight hunger and promote healthy eating habits among school communities.</p>
     		</div>
     	</div>
     		
     	<div class="section">
     		<img class="wwd_image" src="images/img_campaign.png" alt="Campaign for Students">
     		<div class="section-content">
     			<h2>Campaign for Students</h2>
     			<p>In collaboration with schools, DayDayUP organizes campaigns to educate students about the importance of healthy eating and nutrition. These initiatives are designed to raise awareness and 
     			empower students to make informed food choices, contributing to their overall physical and academic development.</p>
     		</div>
     	</div>
     </div>
     
     <div class="container_wwd2">
     	<div class="wwd2-title">Our Success Stories</div>
     </div>
     
     <div class ="success-stories-section">
     	<!-- First Story -->
     	<div class="story">
     		<div class="story-text">
     			<p>In September 2024, DayDayUP proudly delivered over 500 nutritious meal sets to students from low-income families, marking a significant milestone in our mission to combat student hunger. 
     			This achievement was made possible through the dedication and support of 50 committed volunteers from across Malaysia, whose collective efforts ensured that these students received the healthy food they need to thrive.</p>
     		</div>
     		<img class="story-image" src="images/img_story1.png" alt="image1">
     	</div>
     	
     	<!-- Second Story -->
     	<div class="story reverse">
     		<div class="story-text">
     			<p>DayDayUP organized 15 campaigns in various primary and secondary schools to promote awareness about the importance of healthy eating and nutrition. This demonstrates the path to success in 
     			achieving the goal through a long-term strategy.</p>
     		</div>
     		<img class="story-image" src="images/img_story2.png" alt="image2">
     	</div>
     </div>
     <!--What We Do Page Ends Here -->
     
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
	