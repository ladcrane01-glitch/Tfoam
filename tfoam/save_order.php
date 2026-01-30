<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

include "db.php";

$name = $_POST['customer_name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$order = $_POST['order_details'];
$total = $_POST['total_amount'];

$query = "INSERT INTO orders 
(customer_name, phone, address, order_details, total_amount)
VALUES ($1, $2, $3, $4, $5) RETURNING id";

$result = pg_query_params($conn, $query, 
  [$name, $phone, $address, $order, $total]
);

$row = pg_fetch_assoc($result);
$order_id = $row['id'];

header("Location: pay.php?order_id=$order_id");
exit;
?>
