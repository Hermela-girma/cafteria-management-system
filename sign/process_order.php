<?php
$conn=mysqli_connect('localhost','root','','cafe','3307');
if(isset($_POST['submit'])){
    // Retrieve form data
    $order_id=$_POST['order_id'];
    $order_timestamp = date('Y-m-d H:i:s');
    $stud_id = $_POST['stud_id'];
    $item_name = $_POST['item_name'];
    $quantity = $_POST['quantity'];
    $delivery = $_POST['delivery'];

    



    // Generate Fast Order ID and Timestamp
    $order_id = uniqid('order_');
    

    $sql = "INSERT INTO `order` (order_id, order_timestamp, stud_id, item_name, quantity, delivery) VALUES ('$order_id', '$order_timestamp', '$stud_id', '$item_name', '$quantity', '$delivery')";
    if (mysqli_query($conn, $sql)){
        //succses message

    } else{
        echo "error:" .mysqli_error($conn);
    }
        
    

    // Display the order summary
    echo "<h2>Order Summary</h2>";
    echo "Order ID: " . $order_id . "<br>";
    echo "Student ID: " . $stud_id . "<br>";
    echo "Item name: " . $item_name . "<br>";
    echo "Quantity: " . $quantity . "<br>";
    echo "Delivery Method: " . $delivery . "<br>";
    echo "Order Timestamp: " . $order_timestamp . "<br>";

    header("location: payment.php");

}

?>