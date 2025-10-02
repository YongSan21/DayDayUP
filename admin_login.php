<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    require('admin_login_functions.inc.php');
    
    $dbc = mysqli_connect("localhost", "root", "", "daydayup") OR die('Could not connect to MySQL: ' . mysqli_connect_error());
    
    list($check, $data) = check_login($dbc, $_POST['email'], $_POST['password']);
    
    if ($check) {
        
        session_start();
        $_SESSION['admin_id'] = $data['admin_id'];
        $_SESSION['admin_name'] = $data['admin_name'];
        
        $_SESSION['login_time'] = time();
        
        redirect_user('admin_loggedin.php');
        
    } else {
        
        $errors = $data;
    }
    
    mysqli_close($dbc);
}

include('admin_login_page.inc.php');

?>
