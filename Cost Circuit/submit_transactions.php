<?php
include 'db_connect.php';


// Generate a unique transaction ID (e.g., using a timestamp and random number)
$transaction_id = uniqid('TDMKCD', true);

$booth_id = $_POST['booth_id'];
$service_id = $_POST['service_id'];
$transaction_amount = $_POST['transaction_amount'];
$tax_amount = $_POST['tax_amount'];
$transaction_date = $_POST['transaction_date'];

$sql = "INSERT INTO transactions (transaction_id, booth_id, service_id, transaction_amount, tax_amount, transaction_date) 
VALUES ('$transaction_id', '$booth_id', '$service_id', '$transaction_amount', '$tax_amount', '$transaction_date')";

if ($conn->query($sql) === TRUE) {
    echo "New transaction record created successfully with Transaction ID: " . $transaction_id;
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();

