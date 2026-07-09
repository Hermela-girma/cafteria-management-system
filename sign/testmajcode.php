<?php
$conn= mysqli_connect('localhost','root','','cafe','3307');

if(isset($_POST['btn-maj-submit'])){
    
    $itemmaj_name=$_POST['itemmaj_name'];
    $description=$_POST['description'];

    $in ="INSERT INTO itemmaj_cat(itemmaj_name,description) values( '$itemmaj_name', '$description')";
    mysqli_query($conn,$in);
}
if(isset($_POST['btn-sub-submit'])){
    $itemsubcat_name= $_POST['itemsubcat_name'];
    $description= $_POST['description'];
    $major_catagory=$_POST['major_catagory'];
    
    

    $in = "INSERT INTO itemsubcat(itemsubcat_name,description, major_catagory) VALUES('$itemsubcat_name','$description', '$major_catagory')";
    mysqli_query($conn, $in);
}


if(isset($_POST)[''])



?>