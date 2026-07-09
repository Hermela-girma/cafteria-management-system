<?php
$conn=mysqli_connect('localhost','root','','cafe','3307');

if(isset($_POST['btn-admin-submit'])){
    $Email = $_POST['Email'];
    $password = $_POST['password'];
    
    $sql="SELECT * FROM Admin WHERE Email='$Email' and password='$password'";
    $result=Mysqli_query($conn,$sql);
    $row=mysqli_fetch_array($result,MYSQLI_ASSOC);
    $count=mysqli_num_rows($result);


    if($count==1){
    echo 'succssesfull login';
    header("location: Admindashboard.php");

    
    }
    else{
        echo 'Try again';

    }

}






?>