<?php
header("Content-Type: application/json");

include "../db.php";

$id = $_POST["id"] ?? null;
$amount = $_POST["amount"] ?? null;
$type = $_POST["type"] ?? null;
$category = $_POST["category"] ?? null;
$note = $_POST["note"] ?? null;

if (!$id || !$amount || !$type || !$category || !$note) {
  echo json_encode([
    "status" => "error",
    "message " => "Missing required fields",
  ]);
  exit();
}

if (!is_numeric($amount)) {
  echo json_encode([
    "status" => "error",
    "message " => "Amount must be numeric!",
  ]);
  exit();
}

$stmt = $conn->prepare("UPDATE transactions SET amount=?, type=?, category=?,note=?, WHERE id=?");

if (!$stmt) {
  echo json_encode([
    "status" => "error",
    "message" => $conn->error,
  ]);
  exit();
}

$stmt->bind_param("issi", $amount, $type, $category, $note, $id);

if ($stmt->execute()) {
  echo json_encode([
    "status" => "success",
    "message" => "Transaction updated",
  ]);
} else {
  echo json_encode([
    "status" => "error",
    "message" => $stmt->error,
  ]);
}

$stmt->close();
?>
