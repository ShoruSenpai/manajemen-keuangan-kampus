<?php
header("Content-Type: application/json");

include "../db.php";

$incomeQuery = $conn->query("SELECT SUM(amount) AS total FROM transactions WHERE type='income'");
$expenseQuery = $conn->query("SELECT SUM(amount) AS total FROM transactions WHERE type='expense'");

if (!$incomeQuery || !$expenseQuery) {
  echo json_encode([
    "status" => "error",
    "message" => "Query error! Err: " . $conn->error,
  ]);
  exit();
}

$income = $incomeQuery->fetch_assoc()["total"] ?? 0;
$expense = $expenseQuery->fetch_assoc()["total"] ?? 0;

$balance = $income - $expense;

echo json_encode([
  "status" => "success",
  "income" => (int) $income,
  "expense" => (int) $expense,
  "balance" => (int) $income - (int) $expense,
]);
?>
