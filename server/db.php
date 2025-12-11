<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "financial_management");

if ($conn->connect_error) {
  json_encode([
    "status" => "error",
    "message" => "Database Connection Failed! Error: " . $conn->connect_error,
  ]);
  exit();
}
?>
