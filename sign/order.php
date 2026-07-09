<?php
include('process_order.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Order Form</title>
    <link rel="stylesheet" href="order1.css">
    
</head>
<body>

<h2>Food Order Form</h2>
<div calss= "order">
<form action="order.php" method="POST">
    <label for="order_id">Order ID:</label>
    <input type="text" id="order_id" name="order_id" required>

    <label for="stud_id">Student ID:</label>
    <input type="text" id="stud_id" name="stud_id" required>

    <label for="item_id">Item name:</label>
    <input type="text" id="item_name" name="item_name" required>

    <label for="quantity">Quantity:</label>
    <input type="number" id="quantity" name="quantity" min="1" required>

    <label for="delivery">Delivery Method:</label>
    <select id="delivery" name="delivery" required>
        <option value="pickup">Pickup</option>
        <option value="delivery">Delivery</option>
    </select>

    <input type="submit" value="order" name="submit">
</form>
</div>
</body>
</html>