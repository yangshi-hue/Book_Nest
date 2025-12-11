<?php
// Desired new password
$newPassword = 'TestPass123';

// Generate a bcrypt hash
$newHash = password_hash($newPassword, PASSWORD_BCRYPT);

echo "New password hash: " . $newHash;
?>
