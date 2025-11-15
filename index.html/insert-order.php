<?php
include 'db.php';

$order_number    = $_POST['order_number'];
$product_name    = $_POST['product_name'];
$product_price   = $_POST['product_price'];
$subtotal        = $_POST['subtotal'];
$shipping        = $_POST['shipping'];
$tax             = $_POST['tax'];
$total           = $_POST['total'];
$delivery_method = $_POST['delivery_method'];
$customer_name   = $_POST['customer_name'];
$customer_email  = $_POST['customer_email'];
$customer_phone  = $_POST['customer_phone'];
$customer_address= $_POST['customer_address'];
$customer_city   = $_POST['customer_city'];
$customer_state  = $_POST['customer_state'];
$customer_zip    = $_POST['customer_zip'];
$customer_country= $_POST['customer_country'];
$notes           = $_POST['notes'];
$order_date      = date("Y-m-d H:i:s");
$created_at      = date("Y-m-d H:i:s");

$sql = "INSERT INTO orders (
    order_number, product_name, product_price, subtotal, shipping, tax, total,
    delivery_method, customer_name, customer_email, customer_phone, customer_address,
    customer_city, customer_state, customer_zip, customer_country, notes,
    order_date, created_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssdddddsssssssssss",
    $order_number,
    $product_name,
    $product_price,
    $subtotal,
    $shipping,
    $tax,
    $total,
    $delivery_method,
    $customer_name,
    $customer_email,
    $customer_phone,
    $customer_address,
    $customer_city,
    $customer_state,
    $customer_zip,
    $customer_country,
    $notes,
    $order_date,
    $created_at
);

if ($stmt->execute()) {
    echo "Order saved successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>