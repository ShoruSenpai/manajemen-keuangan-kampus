<?php
error_reporting(0);
ini_set("display_errors", 0);
header("Content-Type: application/json");

include "../db.php";

// get post
$amount = $_POST["amount"] ?? null;
$type = $_POST["type"] ?? null;
$category = $_POST["category"] ?? null;
$note = $_POST["note"] ?? null;

// Validasi input
if ($amount === null || $type === null || $category === null) {
  echo json_encode([
    "status" => "error",
    "message" => "Missing required fields",
  ]);
  exit();
}

if (!is_numeric($amount)) {
  echo json_encode([
    "status" => "error",
    "message" => "Jumlah harus berupa angka!",
  ]);
  exit();
}

if ($type !== "income" && $type !== "expense") {
  echo json_encode([
    "status" => "error",
    "message" => "Tipe transaksi tidak valid!",
  ]);
  exit();
}

// prepare
$stmt = $conn->prepare(
  "INSERT INTO transactions (amount, type, category, note) VALUES (?, ?, ?, ?)",
);

if (!$stmt) {
  echo json_encode([
    "status" => "error",
    "message" => "Prepare error! Err: " . $conn->error,
  ]);
  exit();
}

$stmt->bind_param("isss", $amount, $type, $category, $note);

if ($stmt->execute()) {
  echo json_encode([
    "status" => "success",
    "message" => "Transaksi berhasil!",
  ]);
} else {
  echo json_encode([
    "status" => "error",
    "message" => "Database error: " . $stmt->error,
  ]);
}

?>
