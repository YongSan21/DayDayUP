<?php
function redirect_user($page) {
    $url = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);
    $url = rtrim($url, '/\\');
    $url .= '/' . $page;
    header("Location: $url");
    exit();
}

function check_login($dbc, $email = '', $password = '') {
    $errors = array();
    
    // Validate the email address:
    if (empty($email)) {
        $errors[] = 'You forgot to enter your email address.';
    } else {
        $e = mysqli_real_escape_string($dbc, trim($email));
    }
    
    // Validate the password:
    if (empty($password)) {
        $errors[] = 'You forgot to enter your password.';
    } else {
        $p = mysqli_real_escape_string($dbc, trim($password));
    }
    
    if (empty($errors)) {
        
        $q = "SELECT id, name, email, password FROM ddutable WHERE email='$e'";
        $r = @mysqli_query($dbc, $q);
        
        // Check the result:
        if (mysqli_num_rows($r) == 1) {
            // Fetch the record:
            $row = mysqli_fetch_array($r, MYSQLI_ASSOC);
            
            // Verify password
            if (password_verify($p, $row['password'])) {
                // Return true and the record:
                return array(true, $row);
            } else {
                $errors[] = 'The email address and password entered do not match those on file.';
            }
        } else { // No such user
            $errors[] = 'The email address and password entered do not match those on file.';
        }
    }

    return array(false, $errors);
}
?>
