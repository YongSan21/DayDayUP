<?php
function redirect_user($page) {
    $protocol = isset($_SERVER['HTTPS']) ? 'https' : 'http';
    $url = $protocol . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);
    $url = rtrim($url, '/\\') . '/' . $page;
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
        $stmt = $dbc->prepare("SELECT admin_id, admin_name, email, password FROM admin WHERE email = ?");
        $stmt->bind_param("s", $e);
        $stmt->execute();
        $result = $stmt->get_result();
        
        // Check the result:
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($p, $row['password'])) {
                return array(true, $row);
            } else {
                $errors[] = 'Invalid login credentials.';
            }
        } else {
            $errors[] = 'Invalid login credentials.';
        }
    }
    
    return array(false, $errors);
}
?>
