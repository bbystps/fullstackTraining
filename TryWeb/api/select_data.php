<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rht_sample";

$query_id = $_GET['queryId'];

try {
  $conn = new PDO(
    "mysql:host=$servername;dbname=$dbname;charset=utf8mb4",
    $username,
    $password,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
  );
} catch (PDOException $e) {
  http_response_code(500);
  echo json_encode([]);
  exit;
}

try {
  $sql = "SELECT * FROM sensor_value WHERE id = :query_id";
  $stmt = $conn->prepare($sql);
  $stmt->bindParam(':query_id', $query_id, PDO::PARAM_INT);
  $stmt->execute();
  $data = $stmt->fetchAll();

  // Always return a JSON array
  echo json_encode($data);
} catch (PDOException $e) {
  http_response_code(500);
  echo json_encode([]);
}

$conn = null;
