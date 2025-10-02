<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    require('login_functions.inc.php');
    
    $dbc = mysqli_connect("localhost", "root", "", "daydayup") OR die('Could not connect to MySQL: ' . mysqli_connect_error());
    
    // Check the login:
    list($check, $data) = check_login($dbc, $_POST['email'], $_POST['password']);
    
    if ($check) {
        
        // Set the session data:
        session_start();
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['first_name'] = $data['name'];
        
        //Start count time when user login the page
        $_SESSION['login_time'] = time();
        
        // Redirect:
        redirect_user('loggedin.php');
        
    } else {
        
        $errors = $data;
    }
    
    mysqli_close($dbc);
}

// Create the page:
include('login_page.inc.php');

?>
