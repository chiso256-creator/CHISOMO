reset.php
<?php
// CONFIGURATION
$new_password = "NewSecurePassword123"; // CHANGE THIS to your desired password

// Generate the Bcrypt hash
$hash = password_hash($new_password, PASSWORD_BCRYPT);

echo "Your new password hash is: " . $hash;
?>