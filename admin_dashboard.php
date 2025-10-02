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
    
    <!-- Admin Dashboard Page Starts Here-->
    <div class="container">
        <div class="slider">
            <div class="caption__">Admin Dashboard</div>
        </div>
    </div>
    
    <!-- Registered Users Section Starts Here -->
    <?php
        echo '<h1>Registered Users</h1>';
    
        // Include database connection
        require('mysqli_connect.php');
    
        // Define the number of records to display per page
        $display = 10;
    
        // Determine the total number of pages
        if (isset($_GET['p']) && is_numeric($_GET['p'])) {
            $pages = $_GET['p'];
        } else {
            $q = "SELECT COUNT(id) FROM ddutable";
            $r = mysqli_query($dbc, $q) or die('Query failed: ' . mysqli_error($dbc));
            $row = mysqli_fetch_array($r, MYSQLI_NUM);
            $records = $row[0];
            $pages = ($records > $display) ? ceil($records / $display) : 1;
        }
    
        // Determine the starting point
        $start = (isset($_GET['s']) && is_numeric($_GET['s'])) ? $_GET['s'] : 0;
    
        // Determine the sorting order
        $sort = (isset($_GET['sort'])) ? $_GET['sort'] : 'rd';
        $order_by = match($sort) {
            'n' => 'name ASC',
            'rd' => 'registration_date ASC',
            default => 'registration_date ASC',
        };
    
        // Fetch the user records
        $q = "SELECT id, name, phone, age, email, address, registration_date 
              FROM ddutable 
              ORDER BY $order_by 
              LIMIT $start, $display";
        $r = mysqli_query($dbc, $q) or die('Query failed: ' . mysqli_error($dbc));
    
        // Display the table
        echo '<table align="center" cellspacing="0" cellpadding="5" width="75%">
        <tr>
            <td align="left"><b>Edit</b></td>
            <td align="left"><b>Delete</b></td>
            <td align="left"><b><a href="admin_dashboard.php?sort=n&p=' . $pages . '&s=' . $start . '">Name</a></b></td>
            <td align="left"><b>Phone</b></td>
            <td align="left"><b>Age</b></td>
            <td align="left"><b>Email</b></td>
            <td align="left"><b>Address</b></td>
            <td align="left"><b><a href="admin_dashboard.php?sort=rd&p=' . $pages . '&s=' . $start . '">Date Registered</a></b></td>
        </tr>';
    
        $bg = '#eeeeee';
        while ($row = mysqli_fetch_array($r, MYSQLI_ASSOC)) {
            $bg = ($bg == '#eeeeee' ? '#ffffff' : '#eeeeee');
            echo '<tr bgcolor="' . $bg . '">
            <td align="left"><a href="edit_user.php?id=' . $row['id'] . '">Edit</a></td>
            <td align="left"><a href="delete_user.php?id=' . $row['id'] . '">Delete</a></td>
            <td align="left">' . $row['name'] . '</td>
            <td align="left">' . $row['phone'] . '</td>
            <td align="left">' . $row['age'] . '</td>
            <td align="left">' . $row['email'] . '</td>
            <td align="left">' . $row['address'] . '</td>
            <td align="left">' . $row['registration_date'] . '</td>
            </tr>';
        }
        echo '</table>';
    
        mysqli_free_result($r);
    
        // Pagination links
        if ($pages > 1) {
            echo '<br /><p>';
            $current_page = ($start / $display) + 1;
    
            if ($current_page != 1) {
                echo '<a href="admin_dashboard.php?s=' . ($start - $display) . '&p=' . $pages . '&sort=' . $sort . '">Previous</a> ';
            }
    
            for ($i = 1; $i <= $pages; $i++) {
                if ($i != $current_page) {
                    echo '<a href="admin_dashboard.php?s=' . ($display * ($i - 1)) . '&p=' . $pages . '&sort=' . $sort . '">' . $i . '</a> ';
                } else {
                    echo $i . ' ';
                }
            }
    
            if ($current_page != $pages) {
                echo '<a href="admin_dashboard.php?s=' . ($start + $display) . '&p=' . $pages . '&sort=' . $sort . '">Next</a>';
            }
    
            echo '</p>';
        }
    ?>
    <!-- Registered Users Section Ends Here -->

    <!-- Donation Record Starts Here -->
    <?php
        echo '<h1>Donation Record</h1>';
    
        // Define the number of records to display per page
        $display = 10;
    
        // Determine the total number of pages
        if (isset($_GET['p']) && is_numeric($_GET['p'])) {
            $pages = $_GET['p'];
        } else {
            $q = "SELECT COUNT(donation_id) FROM donation";
            $r = mysqli_query($dbc, $q) or die('Query failed: ' . mysqli_error($dbc));
            $row = mysqli_fetch_array($r, MYSQLI_NUM);
            $records = $row[0];
            $pages = ($records > $display) ? ceil($records / $display) : 1;
        }
    
        // Determine the starting record
        $start = (isset($_GET['s']) && is_numeric($_GET['s'])) ? $_GET['s'] : 0;
    
        // Determine the sorting order
        $sort = (isset($_GET['sort'])) ? $_GET['sort'] : 'dd';
        $order_by = match($sort) {
            'n' => 'name ASC',
            'da' => 'donation_amount DESC',
            'dd' => 'donation_date DESC',
            default => 'donation_date DESC',
        };
    
        // Fetch the donation records
        $q = "SELECT name, phone, email, donation_amount, payment_method, donation_date 
              FROM donation 
              ORDER BY $order_by 
              LIMIT $start, $display";
        $r = mysqli_query($dbc, $q) or die('Query failed: ' . mysqli_error($dbc));
    
        // Display the table
        echo '<table align="center" cellspacing="0" cellpadding="5" width="75%">
        <tr>
            <td align="left"><b><a href="admin_dashboard.php?sort=n&p=' . $pages . '&s=' . $start . '">Name</a></b></td>
            <td align="left"><b>Phone</b></td>
            <td align="left"><b>Email</b></td>
            <td align="left"><b><a href="admin_dashboard.php?sort=da&p=' . $pages . '&s=' . $start . '">Donation Amount</a></b></td>
            <td align="left"><b>Payment Method</b></td>
            <td align="left"><b><a href="admin_dashboard.php?sort=dd&p=' . $pages . '&s=' . $start . '">Donation Date</a></b></td>
        </tr>';
    
        $bg = '#eeeeee';
        while ($row = mysqli_fetch_array($r, MYSQLI_ASSOC)) {
            $bg = ($bg == '#eeeeee' ? '#ffffff' : '#eeeeee');
            echo '<tr bgcolor="' . $bg . '">
            <td align="left">' . $row['name'] . '</td>
            <td align="left">' . $row['phone'] . '</td>
            <td align="left">' . $row['email'] . '</td>
            <td align="left">' . $row['donation_amount'] . '</td>
            <td align="left">' . ucfirst($row['payment_method']) . '</td>
            <td align="left">' . $row['donation_date'] . '</td>
            </tr>';
        }
        echo '</table>';
    
        mysqli_free_result($r);
        mysqli_close($dbc);
    
        // Pagination links
        if ($pages > 1) {
            echo '<br /><p>';
            $current_page = ($start / $display) + 1;
    
            if ($current_page != 1) {
                echo '<a href="admin_dashboard.php?s=' . ($start - $display) . '&p=' . $pages . '&sort=' . $sort . '">Previous</a> ';
            }
    
            for ($i = 1; $i <= $pages; $i++) {
                if ($i != $current_page) {
                    echo '<a href="admin_dashboard.php?s=' . ($display * ($i - 1)) . '&p=' . $pages . '&sort=' . $sort . '">' . $i . '</a> ';
                } else {
                    echo $i . ' ';
                }
            }
    
            if ($current_page != $pages) {
                echo '<a href="admin_dashboard.php?s=' . ($start + $display) . '&p=' . $pages . '&sort=' . $sort . '">Next</a>';
            }
    
            echo '</p>';
        }
    ?>
    <!-- Donation Record Ends Here -->

    <!-- Admin Dashboard Page Ends Here-->
            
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
    