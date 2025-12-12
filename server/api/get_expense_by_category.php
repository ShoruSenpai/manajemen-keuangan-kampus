<?php
header("Content-Type: application/json");
include "../db.php";

try {
  $query = "
    SELECT category, SUM(amount) AS total
    FROM transactions
    WHERE type = 'expense'
    GROUP BY category
  ";

  $result = $conn->query($query);

  if (!$result) {
    echo json_encode([
      "status" => "error",
      "message" => "Error saat mengambil data kategori pengeluaran",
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
} catch (Exception $e) {
  echo json_encode([
    "status" => "error",
    "message" => $e->getMessage(),
  ]);
}
