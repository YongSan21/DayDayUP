<?php
session_start();
$session_timeout = 15;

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
    <title>DayDayUP</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="home.css">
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
	
	<!--Home Page Starts Here-->
    <div class="container">
        <div class="slider">
            <div class="caption_">DayDayUP</div>
            <div class="text_">Zero Hunger</div>
            <a style="top: 355px;" class="btn" href="donation.php">DONATE</a>
        </div>
    </div>
  
    <div class="container_about">
        <div class="about-text">
            <div class="text-area">
                <h2>About</h2>
                <h3>DayDayUP</h3>
                <p>DayDayUP is a non-profit organization established since 2024 dedicated to ending student hunger and malnutrition. Since its inception, DayDayUP has been working to ensure that students from underprivileged communities have access to nutritious meals, 
                which are vital for their academic performance and healthy development. Our focus includes partnering with local farms and schools to provide balanced meals to students in need.</p>
                <p>We are non-discriminatory and inclusive in our approach, welcoming support from all sectors of society to join our mission. DayDayUP remains committed to <strong>Sustainable Development Goal 2: Zero Hunger</strong>, 
                believing that no student should be left behind due to food insecurity.</p>
            </div>
            <div class="icons">
                <div class="about-icon">
                    <img src="images/img_icon1.png" alt="Icon 1">
                </div>
                <div class="about-icon">
                    <img src="images/img_icon2.png" alt="Icon 2">
                </div>
                <div class="about-icon">
                    <img src="images/img_icon3.png" alt="Icon 3">
                </div>
            </div>
        </div>
    </div>
    
    <div class="mission">
        <img src="images/img_sdg2.png" alt="Zero Hunger" class="mission-image">
    </div>
    
    <div class="values-section">
        <div class="value-card">
            <img src="images/img_heart.png" alt="Heart Icon" class="card-icon">
            <div class="card-content">
                <h3>VISION</h3>
                <p>Nourishing futures, one meal at a time.</p>
            </div>
        </div>
        <div class="value-card">
            <img src="images/img_heart.png" alt="Heart Icon" class="card-icon">
            <div class="card-content">
                <h3>MOTTO</h3>
                <p>A world where no student is held back by hunger, empowered to reach their full potential through access to nutritious food.</p>
            </div>
        </div>
        <div class="value-card">
            <img src="images/img_heart.png" alt="Heart Icon" class="card-icon">
            <div class="card-content">
                <h3>RM 0.00</h3>
                <p>Total assistance provided in monetary value in 2024.</p>
            </div>
        </div>
    </div>
    
    <div class="contribution-section">
        <h2>HOW YOU CAN CONTRIBUTE</h2>
        <div class="contribution-options">
            <a href="volunteering.php" class="option volunteer">
                <div class="overlay">
                    <span>Volunteer</span>
                </div>
            </a>
            <a href="donation.php" class="option donate">
                <div class="overlay">
                    <span>Donate</span>
                </div>
            </a>
            <a href="partnerships.php" class="option partner">
                <div class="overlay">
                    <span>Partner</span>
                </div>
            </a>
        </div>
    </div>
    <!--Home Page Ends Here-->
    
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
	