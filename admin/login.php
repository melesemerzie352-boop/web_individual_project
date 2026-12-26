
<?php
session_start();

require_once "../config/database.php";

$error = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

 
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

  
    if ($username === "" || $password === "") {

        $error = "Please enter your username and password.";

    } else {

        
        $sql = "SELECT * FROM admin_users WHERE username = :username";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":username" => $username
        ]);

        $admin = $stmt->fetch();

       
        if ($admin && password_verify($password, $admin["password"])) {

            
            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_username"] = $admin["username"];

            
            header("Location: dashboard.php");
            exit();

        } else {

            $error = "Invalid username or password.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-box {
            background: white;
            padding: 30px;
            width: 320px;
            border-radius: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: black;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

    <div class="login-box">

        <h2>Administrator Login</h2>

        <?php if ($error !== ""): ?>
            <p class="error">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="">

            <label>Username</label>
            <input
                type="text"
                name="username"
                required
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                required
            >

            <button type="submit">Login</button>

        </form>

    </div>

</body>
</html>
