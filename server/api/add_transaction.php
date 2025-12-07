<?php
include "../db.php";

$amount = $_POST["amount"];
$type = $_POST["type"];
$category = $_POST["category"];
$note = $_POST["node"];

$stmt = $conn->prepare(
  "INSERT INTO transactions (amount, type, category, note) VALUES (?, ?, ?, ?)",
);
$stmt->bind_param("isss", $amount, $type, $category, $note);
$stmt->execute;

echo json_encode(["status" => "ok"]);
?>
