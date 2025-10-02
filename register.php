<?php
$page_title = 'Register';

if($_SERVER["REQUEST_METHOD"] === "POST"){
    
    require('mysqli_connect.php');
    
    $errors = array();
    
    //Name Validation
    if (empty($_POST['name'])) {
        $errors[] = 'You forgot to enter your name.';
    } else {
        $name = mysqli_real_escape_string($dbc, trim($_POST['name']));
        if (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
            $errors[] = 'Name should only contain alphabets.';
        }
    }
    
    //Phone Number Validation
    if (empty($_POST['phone_number'])) {
        $errors[] = 'You forgot to enter your phone number.';
    } else {
        $phone_number = mysqli_real_escape_string($dbc, trim($_POST['phone_number']));
        if (!preg_match("/^01[0-46-9]-\d{7}$/", $phone_number)) {
            $errors[] = 'Phone number must be in the format 01X-XXXXXXX.';
        }
    }
    
    //Age Validation
    if (empty($_POST['age'])) {
        $errors[] = 'You forgot to enter your age.';
    } else {
        $age = mysqli_real_escape_string($dbc, trim($_POST['age']));
        if (!filter_var($age, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
            $errors[] = 'Please enter a valid age (positive integer).';
        }
    }
    
    //Email Validation
    if (empty($_POST['email'])) {
        $errors[] = 'You forgot to enter your email address.';
    } else {
        $email = mysqli_real_escape_string($dbc, trim($_POST['email']));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format.';
        }
    }
    
    //Address Validation
    if(empty($_POST["address"])){
        $errors[] = 'You forgot to enter your address.';
    } else {
        $address = mysqli_real_escape_string($dbc, trim($_POST['address']));
    }
    
    //Password Validation
    if (empty($_POST['password'])) {
        $errors[] = 'You forgot to enter your password.';
    } else {
        $password = mysqli_real_escape_string($dbc, trim($_POST['password']));
    }
    
    //Confirm Password Validation
    if (empty($_POST['confirm_password'])) {
        $errors[] = 'You forgot to confirm your password.';
    } elseif ($_POST['password'] !== $_POST['confirm_password']) {
        $errors[] = 'Passwords do not match.';
    }
    
    //Process Data If No Errors
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO ddutable (name, phone, age, email, address, password, registration_date)
                  VALUES ('$name', '$phone_number', $age, '$email', '$address', '$hashed_password', NOW())";
        
        $result = @mysqli_query($dbc, $query);
        if ($result) {
            echo '<h1>Thank you!</h1>
                  <p>You are now registered successfully.</p>';
            echo '<script>setTimeout(function(){ window.location.href = "sign_in.php"; }, 2000);</script>';
        } else {
            echo '<h1>System Error</h1>
                  <p class="error">You could not be registered due to a system error. We apologize for any inconvenience.</p>';
            echo '<p>' . mysqli_error($dbc) . '<br /><br />Query: ' . $query . '</p>';
        }
        
        mysqli_close($dbc); // Close the Database Connection
        
        exit();
        
    } else {
        
        echo '<h1>Error!</h1>
		<p class="error">The following error(s) occurred:<br />';
        foreach ($errors as $msg) {
            echo " - $msg<br />\n";
        }
        echo '</p><p>Please try again.</p><p><br /></p>';
    } 
    
    mysqli_close($dbc);
}
?>

<h1>Register</h1>
<form action="register.php" method="post">
    <p>Name: <input type="text" name="name" value="<?php if (isset($_POST['name'])) echo $_POST['name']; ?>" /></p>
    <p>Phone Number: <input type="text" name="phone_number" value="<?php if (isset($_POST['phone_number'])) echo $_POST['phone_number']; ?>" /></p>
    <p>Age: <input type="number" name="age" value="<?php if (isset($_POST['age'])) echo $_POST['age']; ?>" /></p>
    <p>Email Address: <input type="email" name="email" value="<?php if (isset($_POST['email'])) echo $_POST['email']; ?>" /></p>
    <p>Address: <textarea name="address"><?php if (isset($_POST['address'])) echo $_POST['address']; ?></textarea></p>
    <p>Password: <input type="password" name="password" /></p>
    <p>Confirm Password: <input type="password" name="confirm_password" /></p>
    <p><input type="submit" value="Register" /></p>
</form>
