<?php
// Local database settings
$host = 'localhost';
$user = 'root';       
$pass = '';          
$db   = 'city_events';

// Online database settings 
// $host = 'online_host';
// $user = 'online_user';
// $pass = 'online_password';
// $db   = 'online_db';

$conn = new mysqli($host, $user, $pass, $db);

// check connection
if ($conn->connect_error) {
    // database connection failed
    die('Database connection failed: ' . $conn->connect_error);
}

// set charset
$conn->set_charset('utf8mb4');
