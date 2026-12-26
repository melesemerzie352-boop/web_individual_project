
<?php


session_start();


if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}


require_once "../config/database.php";


if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$success = "";
$error = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    
    $token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $token)) {

        $error = "Invalid request. Please refresh the page.";

    } else {

        $action = $_POST["action"] ?? "";
        $messageId = filter_input(
            INPUT_POST,
            "message_id",
            FILTER_VALIDATE_INT
        );

        if (!$messageId || $messageId <= 0) {

            $error = "Invalid message ID.";

        } elseif ($action === "mark_read") {

            
            $sql = "UPDATE contact_messages
                    SET status = 'read'
                    WHERE id = :id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":id" => $messageId
            ]);

            $success = "Message marked as read.";

        } elseif ($action === "delete") {

           
            $sql = "DELETE FROM contact_messages
                    WHERE id = :id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":id" => $messageId
            ]);

            $success = "Message deleted successfully.";

        } else {

            $error = "Invalid action.";

        }
    }
}

// Retrieve all contact messages
$sql = "SELECT * FROM contact_messages
        ORDER BY created_at DESC";

$stmt = $conn->query($sql);

$messages = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Contact Messages</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        header {
            background: #111;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: white;
            text-decoration: none;
            background: #444;
            padding: 10px 15px;
            border-radius: 5px;
        }

        .container {
            padding: 30px;
        }

        .message-card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .message-card h3 {
            margin-top: 0;
        }

        .message-text {
            background: #f4f4f4;
            padding: 15px;
            border-radius: 5px;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .status {
            font-weight: bold;
        }

        .unread {
            color: #dc3545;
        }

        .read {
            color: #198754;
        }

        button {
            padding: 9px 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px 5px 5px 0;
        }

        .read-button {
            background: #198754;
            color: white;
        }

        .delete-button {
            background: #dc3545;
            color: white;
        }

        .success {
            color: #198754;
            background: #d1e7dd;
            padding: 12px;
        }

        .error {
            color: #842029;
            background: #f8d7da;
            padding: 12px;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
        }

        @media (max-width: 600px) {

            header {
                flex-direction: column;
                gap: 15px;
            }

            .container {
                padding: 15px;
            }

        }

    </style>

</head>

<body>

<header>

    <h2>Contact Messages</h2>

    <a href="dashboard.php">Back to Dashboard</a>

</header>

<div class="container">

    <h1>Manage Visitor Messages</h1>

    <?php if ($success !== ""): ?>

        <p class="success">
            <?php echo htmlspecialchars($success); ?>
        </p>

    <?php endif; ?>

    <?php if ($error !== ""): ?>

        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php endif; ?>

    <p>
        Total messages:
        <strong><?php echo count($messages); ?></strong>
    </p>

    <?php if (count($messages) > 0): ?>

        <?php foreach ($messages as $message): ?>

            <div class="message-card">

                <h3>
                    <?php echo htmlspecialchars($message["name"]); ?>
                </h3>

                <p>
                    <strong>Father's Name:</strong>
                    <?php echo htmlspecialchars($message["father_name"]); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($message["email"]); ?>
                </p>

                <p>
                    <strong>Date Received:</strong>
                    <?php echo htmlspecialchars($message["created_at"]); ?>
                </p>

                <p>
                    <strong>Status:</strong>

                    <span class="status <?php echo htmlspecialchars($message["status"]); ?>">

                        <?php echo htmlspecialchars($message["status"]); ?>

                    </span>

                </p>

                <h4>Message:</h4>

                <div class="message-text">
                    <?php echo htmlspecialchars($message["message"]); ?>
                </div>

                <form method="POST" action="">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
                    >

                    <input
                        type="hidden"
                        name="message_id"
                        value="<?php echo (int)$message["id"]; ?>"
                    >

                    <?php if ($message["status"] === "unread"): ?>

                        <button
                            type="submit"
                            name="action"
                            value="mark_read"
                            class="read-button"
                        >
                            Mark as Read
                        </button>

                    <?php endif; ?>

                    <button
                        type="submit"
                        name="action"
                        value="delete"
                        class="delete-button"
                        onclick="return confirm('Are you sure you want to delete this message?');"
                    >
                        Delete Message
                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty">
            <h3>No Contact Messages Found</h3>
            <p>Messages submitted by visitors will appear here.</p>
        </div>

    <?php endif; ?>

</div>

</body>

</html>
