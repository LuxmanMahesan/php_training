<?php
header("Content-Type: application/json");
$pdo = new PDO("mysql:host=localhost;dbname=test", "root", "");

// LIST
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $stmt = $pdo->query("SELECT * FROM users");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// CREATE
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    $stmt = $pdo->prepare("INSERT INTO users (nom, email) VALUES (:nom, :email)");
    $stmt->execute($data);
    echo json_encode(["status" => "ok"]);
    exit;
}
?>
