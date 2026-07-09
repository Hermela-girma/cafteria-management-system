<?php
$conn = new mysqli('localhost', 'root', '', 'cafe', '3307');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) { 
    $payment_method = $_POST['payment_method'];
    $Amount = $_POST['Amount'];
    $student_name = $_POST['student_name'];
    $payment_date = date('Y-m-d H:i:s'); 
    $item = $_POST['item'];
    
    
    $payment_method = trim($payment_method);
    $Amount = trim($Amount);
    $student_name = trim($student_name);
    $item = trim($item);
    
    
    $in = "INSERT INTO Payment (payment_method, Amount, student_name, payment_date, item) 
           VALUES ('$payment_method', '$Amount', '$student_name', '$payment_date', '$item')";
    
    if (mysqli_query($conn, $in)) {
        $new_id = mysqli_insert_id($conn);
        echo "<script>alert('Payment successful! Your payment ID is: " . $new_id . "');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>