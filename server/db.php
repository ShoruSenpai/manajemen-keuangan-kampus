<?php
$conn = new mysqli("localhost", "root" . "", "financial_manajement");

if ($conn->connect_error) {
  die(json_encode(["error" => $conn->connect_error]));
}
?>
