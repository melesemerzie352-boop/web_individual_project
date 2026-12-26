
<?php

require_once "../config/database.php";


$username = "admin";


$newPassword = "Admin@12345";


$hashedPassword = password_hash(
    $newPassword,
    PASSWORD_DEFAULT
);

$sql = "UPDATE admin_users
        SET password = :password
        WHERE username = :username";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":password" => $hashedPassword,
    ":username" => $username
]);


if ($stmt->rowCount() > 0) {

    echo "Administrator password updated successfully!";

} else {

    echo "No account was updated. Check the username.";

}

?>
