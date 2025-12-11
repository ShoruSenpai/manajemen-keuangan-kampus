<?php
header("Content-Type: application/json");

include "../db.php";

$query = "SELECT * FROM transactions ORDER BY created_at DESC";
$result = $conn->query($query);

if (!$result) {
  echo json_encode([
    "status" => "error",
    "message" => "Query Failed! Err: " . $conn->error,
  ]);
  exit();
}

$data = [];

while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode([
  "status" => "success",
  "data" => $data,
]);
?>
