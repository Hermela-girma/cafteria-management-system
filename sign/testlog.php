
<?php
//student login
$conn=mysqli_connect('localhost','root','','cafe','3307');
if(isset($_POST['btn-stud-submit'])){
    $Email = $_POST['Email'];
    $password = $_POST['password'];

    $sql="SELECT * FROM STUDENT WHERE Email='$Email' and password='$password'";
    $result=mysqli_query($conn,$sql);
    $row=mysqli_fetch_array($result,MYSQLI_ASSOC);
    $count=mysqli_num_rows($result);
    if($count==1){
    echo 'succssesfull login';
    header("location: menu.php");
    }
    else{
        echo 'Try again';

    }


}
// employee login
$conn=mysqli_connect('localhost','root','','cafe','3307');
if(isset($_POST['btn-emp-submit'])){
    $Email = $_POST['Email'];
    $password = $_POST['password'];
    $sql="SELECT * FROM employee WHERE Email='$Email' and password='$password'";
    $result=Mysqli_query($conn,$sql);
    $row=mysqli_fetch_array($result,MYSQLI_ASSOC);
    $count=mysqli_num_rows($result);
    if($count==1){
    echo 'succssesfull login';
    header("location: empdashboard.php");
    }
    else{
        echo 'Try again';

    }

}




?>









