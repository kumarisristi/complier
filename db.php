
<?php
// Database credentials
$servername = "localhost"; // Hostinger MySQL server
$username = "u742581323_sristi";  // Your DB user
$password = "Suryanshsristi@123"; // Your DB password
$dbname = "u742581323_codecomplier"; // Your DB name

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully"; // Test connection
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>

