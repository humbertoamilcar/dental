<?php
$mysqli = new mysqli("localhost", "root", "", "trazabilidad"); // Assuming standard XAMPP setup
if ($mysqli->connect_errno) {
    die("Connect failed: " . $mysqli->connect_error);
}
$result = $mysqli->query("DESCRIBE rol");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Error describing rol: " . $mysqli->error . "\n";
}
echo "----\n";
$result2 = $mysqli->query("SELECT * FROM rol LIMIT 1");
if ($result2) {
    while ($row = $result2->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "Error selecting rol: " . $mysqli->error . "\n";
}
?>
