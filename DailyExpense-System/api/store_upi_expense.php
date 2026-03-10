<?php
include("../config.php"); // DB connection
header("Content-Type: application/json");

// Allow only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Invalid request"]);
    exit;
}

// Read values
$user_id   = $_POST['user_id']   ?? null;
$amount    = $_POST['amount']    ?? null;
$date      = $_POST['date']      ?? null;

// Fixed category for UPI
$category = "UPI";

// Basic validation
if (!$user_id || !$amount || !$date) {
    echo json_encode(["error" => "Missing parameters"]);
    exit;
}

// Optional: sanitize
$amount = floatval($amount);
$date   = date("Y-m-d", strtotime($date));

// Insert query
$query = "INSERT INTO expenses (user_id, expense, expensedate, expensecategory)
          VALUES (?, ?, ?, ?)";

$stmt = $con->prepare($query);
$stmt->bind_param("idss", $user_id, $amount, $date, $category);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "UPI expense added"]);
} else {
    echo json_encode(["error" => "DB insert failed"]);
}

$stmt->close();
$con->close();
