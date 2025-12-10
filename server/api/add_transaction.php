<?php
include "../db.php";

$amount = $_POST["amount"] ?? null;
$type = $_POST["type"] ?? null;
$category = $_POST["category"] ?? null;
$note = $_POST["note"] ?? null;

// Validasi minimal
if ($amount === null || $type === null || $category === null) {
  echo json_encode(["error" => "Missing required fields"]);
  exit();
}

$stmt = $conn->prepare(
  "INSERT INTO transactions (amount, type, category, note) VALUES (?, ?, ?, ?)",
);

$stmt->bind_param("isss", $amount, $type, $category, $note);
$stmt->execute();

echo json_encode(["status" => "ok"]);
?>
