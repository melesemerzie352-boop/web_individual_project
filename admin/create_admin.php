
<?php

require_once "../config/database.php";


$username = "admin";
$plainPassword = "Admin@12345";


$hashedPassword = password_hash(
    $plainPassword,
    PASSWORD_DEFAULT
);


$checkSql = "SELECT id FROM admin_users WHERE username = :username";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->execute([
    ":username" => $username
]);

if ($checkStmt->fetch()) {
    die("Administrator account already exists.");
}


$sql = "INSERT INTO admin_users (username, password)
        VALUES (:username, :password)";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":username" => $username,
    ":password" => $hashedPassword
]);

echo "Administrator account created successfully!";

?>
