<?php
include('testmajcode.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet"  href="submaj.css">
</head>
<body>
    <div class="major">
<form action="itemmaj.php" method="POST">
    <h2>Item major catagory</h2>
    <label>Main Category Name:</label>
    <input type="text" id="itemmaj_name" name="itemmaj_name">
    <label>Description:</label>
    <input type="text"  id="description" name="description">

    <input type="submit" value="submit" name="btn-maj-submit">
</form>
</div>
    
</body>
</html>



