<?php
include "../db.php";

$income =
  $conn->query("SELECT SUM(amount) AS total FROM transactions WHERE type='income'")->fetch_assoc()[
    "total"
  ] ?? 0;
$expense =
  $conn->query("SELECT SUM(amount) AS total FROM transactions WHERE type='expense'")->fetch_assoc()[
    "total"
  ] ?? 0;
$balance = $income - $expense;

echo json_encode([
  "income" => $income,
  "expense" => $expense,
  "balance" => $balance,
]);
?>
