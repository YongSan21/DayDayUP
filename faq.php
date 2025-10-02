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
    <title>DayDayUP | FAQ</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="faq.css">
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
	
	<!--FAQ Page Starts Here-->
    <div class="container">
        <div class="slider">
        	<div class="caption__">Frequently Asked Questions</div>
        </div>
    </div>
    
    <div class="faq-container">
     	<div class="section-content">
     		<h2>What is DayDayUP's mission?</h2>
     		<p>DayDayUP's mission is to end student hunger by providing nutritious meals to children in need, ensuring they can focus on their education and thrive academically and physically.</p>
     	</div>
     	
     	<div class="section-content">
     		<h2>How does DayDayUP source its food?</h2>
     		<p>We partner with local farms to obtain fresh produce and ingredients, as well as collect surplus food from markets, bakeries, and other sources to reduce waste and provide healthy meals for students.</p>
     	</div>
     	
     	<div class="section-content">
     		<h2>Who is eligible to receive meals from DayDayUP?</h2>
     		<p>Our meal programs primarily serve students from low-income families or those experiencing food insecurity. We work closely with schools to identify students in need.</p>
     	</div>
     	
     	<div class="section-content">
     		<h2>How can I contribute to DayDayUP's mission?</h2>
     		<p>You can support us by donating funds, volunteering, or partnering with us to provide resources. Visit our “Get Involved” page for more details on how you can make a difference.</p>
     	</div>
     	
     	<div class="section-content">
     		<h2>Is my donation tax-deductible?</h2>
     		<p>Yes, DayDayUP is a registered non-profit organization, and all donations are tax-deductible in accordance with local laws.</p>
     	</div>
     	
     	<div class="section-content">
     		<h2>Can I volunteer with DayDayUP?</h2>
     		<p>Absolutely! We welcome volunteers to help prepare meals, assist with campaigns, and participate in food distribution. Check out our "Volunteer" section for more information on how to get involved.</p>
     	</div>
     	
     	<div class="section-content">
     		<h2>What educational programs does DayDayUP offer?</h2>
     		<p>In addition to providing meals, we run campaigns in schools to educate students about healthy eating habits and the importance of nutrition for their overall well-being.</p>
     	</div>
     	
     	<div class="section-content">
     		<h2>How can schools collaborate with DayDayUP?</h2>
     		<p>Schools can collaborate with us by participating in our meal programs or hosting awareness campaigns. Contact us directly through the "Get Involved" page for partnership inquiries.</p>
     	</div>
     	
     	<div class="section-content">
     		<h2>How do you ensure the quality of the food provided?</h2>
     		<p>We work with nutrition experts and ensure that all ingredients are fresh and sourced responsibly. Our volunteers are trained to prepare meals that meet high nutritional standards.</p>
     	</div>
     	
     	<div class="section-content">
     		<h2>I am a new volunteer. Do I need to attend any form of briefing or orientation?</h2>
     		<p>Yes, there will be a short briefing before the activity.</p>
     	</div>
     </div>
     <!--FAQ Page Ends Here-->
    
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
	