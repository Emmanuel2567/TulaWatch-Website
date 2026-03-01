<?php
// Auto-detect environment based on server name
if (in_array($_SERVER['SERVER_NAME'], ['localhost', '127.0.0.1'])) {
    // Local server configuration
    $servername = "localhost";
    $username = "root";        // XAMPP default
    $password = "";            // XAMPP default
    $dbname   = "tulwatch_tulawatch";  // Your local DB name
} else {
    // Live server configuration
    $servername = "localhost";
    $username = "tulwatc_tulawatch";
    $password = "";
    $dbname   = "tulwatc_tulawatch";
}

// Create connection
$link = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($link->connect_error) {
    die("Connection failed: " . $link->connect_error);
}

/* Optional: Function to close the connection
function closeConnection() {
    global $link;
    $link->close();
}
*/
?>
