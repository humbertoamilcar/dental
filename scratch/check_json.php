<?php
$pdo = new PDO('mysql:host=localhost;dbname=dental', 'root', '12345678');
$stmt = $pdo->query('SELECT * FROM odontogramas LIMIT 5');
while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    echo "ID: " . $row['id_paciente'] . "\n";
    $data = json_decode($row['datos_json'], true);
    print_r(array_slice($data, 0, 2)); // show just first 2 teeth
}
?>
