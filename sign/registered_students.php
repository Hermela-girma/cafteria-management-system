<?php
  //  $conn=mysqli_connect('localhost','root','','cafe','3307');
include('check.php');

    $v = "SELECT * FROM student";
    $rv = mysqli_query($conn, $v);
    echo $ct = mysqli_num_rows($rv);


    $insert = "INSERT INTO student (stud_firstname) VALUES ('Sara')";
    mysqli_query($conn, $insert);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>