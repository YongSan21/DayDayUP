<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo '<h1>You must be logged in to make a donation.</h1>';
    exit();
}

$page_title = 'Donation';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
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
    
    //Email Validation
    if (empty($_POST['email'])) {
        $errors[] = 'You forgot to enter your email address.';
    } else {
        $email = mysqli_real_escape_string($dbc, trim($_POST['email']));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format.';
        }
    }
    
    //Donation amount Validation
    if (empty($_POST['donation_amount'])) {
        $errors[] = 'You forgot to enter a donation amount.';
    } else {
        $donation_amount = mysqli_real_escape_string($dbc, trim($_POST['donation_amount']));
        if (!is_numeric($donation_amount) || $donation_amount <= 0) {
            $errors[] = 'Donation amount must be a positive number.';
        }
    }
    
    
    //Payment method Validation
    if (empty($_POST['payment_method'])) {
        $errors[] = 'You forgot to select a payment method.';
    } else {
        $payment_method = mysqli_real_escape_string($dbc, trim($_POST['payment_method']));
    }
    
    // Process Data If No Errors
    if (empty($errors)) {
        $query = "INSERT INTO donation (name, phone, email, donation_amount, payment_method, donation_date)
                  VALUES ('$name', '$phone_number', '$email', '$donation_amount', '$payment_method' ,NOW())";
        
        $result = @mysqli_query($dbc, $query);
        if ($result) {
            echo '<h1>Thank you for the donation!</h1>
                  <p>Your donation has been successfully received.</p>';
            echo '<script>setTimeout(function(){ window.location.href = "donation.php"; }, 2000);</script>';
        } else {
            echo '<h1>System Error</h1>
                  <p class="error">Donation could not be processed due to a system error. We apologize for any inconvenience.</p>';
            echo '<p>' . mysqli_error($dbc) . '<br /><br />Query: ' . $query . '</p>';
        }
        
        mysqli_close($dbc); // Close the Database Connection
        exit();
        
    } else { // Report the Errors
        echo '<h1>Error!</h1>
		<p class="error">The following error(s) occurred:<br />';
        foreach ($errors as $msg) { // Print Each Error
            echo " - $msg<br />\n";
        }
        echo '</p><p>Please try again.</p><p><br /></p>';
    }
    
    mysqli_close($dbc);
}
?>
<h1>Donation</h1>
<form action="donation_function.php" method="post">
    <p>Name: <input type="text" name="name" value="<?php if (isset($_POST['name'])) echo $_POST['name']; ?>" /></p>
    <p>Phone Number: <input type="text" name="phone_number" value="<?php if (isset($_POST['phone_number'])) echo $_POST['phone_number']; ?>" /></p>
    <p>Email Address: <input type="email" name="email" value="<?php if (isset($_POST['email'])) echo $_POST['email']; ?>" /></p>
    <p>Donation Amount: <input type="number" name="donation_amount" value="<?php if (isset($_POST['donation_amount'])) echo $_POST['donation_amount']; ?>" required placeholder="Enter donation amount" min="1" /></p>
    <p>Payment Method: 
        <select id="payment_method" name="payment_method" required>
            <option value="">Select a payment method</option>
            <option value="credit_card" <?php if (isset($_POST['payment_method']) && $_POST['payment_method'] === 'credit_card') echo 'selected'; ?>>Credit Card</option>
            <option value="debit_card" <?php if (isset($_POST['payment_method']) && $_POST['payment_method'] === 'debit_card') echo 'selected'; ?>>Debit Card</option>
            <option value="tng" <?php if (isset($_POST['payment_method']) && $_POST['payment_method'] === 'tng') echo 'selected'; ?>>TNG eWallet</option>
        </select>
    </p>
    <p><input type="submit" value="Submit" /></p>
</form>
