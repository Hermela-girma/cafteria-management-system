<?php
$conn=mysqli_connect('localhost','root','','cafe','3307');



if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = mysqli_query($conn,"SELECT * FROM `order`");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Summary</title>
    <link rel="stylesheet" href="ord_sum.css">
</head>
<body>

<h2>Order Summary</h2>
<table>
    <tr>
        <th>Order ID</th>
        <th>Student ID</th>
        <th>Item Name</th>
        <th>Quantity</th>
        <th>Delivery Method</th>
        <th>order_Timestamp</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            
             echo "<tr>
                    <td>{$row['order_id']}</td>
                    <td>{$row['stud_id']}</td>
                    <td>{$row['item_name']}</td>
                    <td>{$row['quantity']}</td>
                    <td>{$row['delivery']}</td>
                    <td>{$row['order_Timestamp']}</td>
                    <td><input type='checkbox' onclick='this.disabled=true; alert(\"Order marked as served!\");'></td>
                    
                    
                    
            
                  </tr>";
        }
    } else {
        echo "No orders found";
    }
    ?>
</table>

</body>
</html>

<?php
$conn->close();
?>
    




