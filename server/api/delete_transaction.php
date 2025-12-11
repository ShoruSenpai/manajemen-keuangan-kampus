<?php
header("Content-Type: application/json");

include "../db.php";

$id = $_POST["id"] ?? null;

if (!$id) {
  echo json_encode([
    "status" => "error",
    "message" => "Missing id",
  ]);
  exit();
}

$stmt = $conn->prepare("DELETE FROM transactions WHERE id=?");

if (!$stmt) {
  echo json_encode([
    "status" => "error",
    "message" => $conn->error,
  ]);
  exit();
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
  echo json_encode([
    "status" => "success",
    "message" => "Transaction deleted",
  ]);
  exit();
} else {
  echo json_encode([
    "status" => "error",
    "message" => $stmt->error,
  ]);
  exit();
}

$stmt->close();
?>
