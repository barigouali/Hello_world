<?php
require "../config/connexion.php";


$newPassword = password_hash("NEW_STRONG_PASSWORD", PASSWORD_DEFAULT);

$stmt = $access->prepare("UPDATE admins SET password = ? WHERE username = ?");
$stmt->execute([$newPassword, "admin"]);

echo "Password updated successfully";
