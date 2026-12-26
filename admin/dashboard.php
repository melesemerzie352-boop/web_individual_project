
<?php


session_start();


if (!isset($_SESSION["admin_id"])) {

    header("Location: login.php");
    exit();

}


require_once "../config/database.php";


$totalSql = "SELECT COUNT(*) FROM contact_messages";
$totalStmt = $conn->query($totalSql);
$totalMessages = $totalStmt->fetchColumn();


$unreadSql = "SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'";
$unreadStmt = $conn->query($unreadSql);
$unreadMessages = $unreadStmt->fetchColumn();


$readSql = "SELECT COUNT(*) FROM contact_messages WHERE status = 'read'";
$readStmt = $conn->query($readSql);
$readMessages = $readStmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        header {
            background-color: #111;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
        }

        .logout {
            background-color: #dc3545;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
        }

        .container {
            padding: 30px;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .card h3 {
            color: #555;
        }

        .number {
            font-size: 32px;
            font-weight: bold;
            color: #111;
        }

        .actions {
            margin-top: 35px;
        }

        .action-button {
            display: inline-block;
            background-color: #111;
            color: white;
            text-decoration: none;
            padding: 13px 20px;
            border-radius: 5px;
            margin-right: 10px;
        }

        .action-button:hover {
            background-color: #444;
        }

        @media (max-width: 700px) {

            .cards {
                grid-template-columns: 1fr;
            }

            header {
                flex-direction: column;
                gap: 15px;
            }

        }

    </style>

</head>

<body>

    <header>

        <h2>Melese Merzie | Admin Panel</h2>

        <a href="logout.php" class="logout">Logout</a>

    </header>

    <div class="container">

        <div class="welcome">

            <h1>Welcome, <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>!</h1>

            <p>Manage your personal website from this dashboard.</p>

        </div>

        

        <div class="cards">

            <div class="card">

                <h3>Total Messages</h3>

                <p class="number">
                    <?php echo $totalMessages; ?>
                </p>

            </div>

            <div class="card">

                <h3>Unread Messages</h3>

                <p class="number">
                    <?php echo $unreadMessages; ?>
                </p>

            </div>

            <div class="card">

                <h3>Read Messages</h3>

                <p class="number">
                    <?php echo $readMessages; ?>
                </p>

            </div>

        </div>


        <div class="actions">

            <h2>Manage Your Website</h2>

            <a href="messages.php" class="action-button">
                View Contact Messages
            </a>

        </div>

    </div>

</body>

</html>
