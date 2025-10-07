<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST"){

    
    $name = $conn->real_escape_string($_POST['name']);
    $amount = (float) $_POST['amount'];
    $type = $_POST['type'] === 'expense' ? 'expense' : 'income';
    $date = $_POST['date'];

    $sql = "INSERT INTO records (name, amount, type, date) VALUES ('$name', $amount, '$type', '$date')";
    $conn->query($sql);
}
header('Location: index.php');
exit();
?>