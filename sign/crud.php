<?php

$conn = new mysqli('localhost', 'root', '', 'cafe','3307');


if ($conn->connect_error) {
    
    die("Connection failed: " . $conn->connect_error);
}
if(isset($_POST['submit'])) {
    $stud_id = $_POST['stud_id'];
    $stud_firstname = $_POST['stud_firstname'];
    $stud_secondname = $_POST['stud_secondname'];
    $stud_lastname = $_POST['stud_lastname'];
    $phone_number = $_POST['phone_number'];
    $payment_method = $_POST['payment_method'];
    $Department = $_POST['Department'];
    $Acadamic_year = $_POST['Acadamic_year'];
    $Gender = $_POST['Gender'];

    $sql = "INSERT INTO student (stud_id, stud_firstname, stud_secondname, stud_lastname, phone_number, payment_method, Department, Acadamic_year, gender) 
            VALUES ('$stud_id', '$stud_firstname', '$stud_secondname', '$stud_lastname', '$phone_number', '$payment_method', '$Department', '$Acadamic_year', '$Gender')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Student added successfully.";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>