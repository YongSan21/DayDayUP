<?php

if (isset($errors) && !empty($errors)) {
    echo '<h1>Error!</h1><p class="error">The following error(s) occurred:<br />';
    foreach ($errors as $msg) {
        echo ' - ' . htmlspecialchars($msg) . '<br />\n';
    }
    echo '</p><p>Please try again.</p>';
}
?>

<h1>Sign In</h1>
<form action="admin_login.php" method="post">
    <p>Email Address: <input type="email" name="email" size="20" maxlength="40" required /></p>
    <p>Password: <input type="password" name="password" size="20" maxlength="40" required /></p>
    <p><input type="submit" name="submit" value="Sign in" class="submit-button" /></p>
</form>
