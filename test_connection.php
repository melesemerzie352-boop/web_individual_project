
<?php

// Include the database connection file
require_once "config/database.php";

// Check whether the connection exists
if ($conn) {

    echo "Database connected successfully!";

} else {

    echo "Database connection failed!";

}

?>
