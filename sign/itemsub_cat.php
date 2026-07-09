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
<div class="sub-major">
<form action="itemsub_cat.php" method="POST">
    <h2>sub major catagory</h2>
    <label>sub Category Name:</label>
    <input type="text" id="itemsubcat_name" name="itemsubcat_name">
    <label>Description</label>
    <input type="text"  id="description" name="description">
    <label for="main_category_id">major Category</label>
        <select id="major_catagory" name="major_catagory" required>
            <option value="">Select Main Category</option>
            <option>Food</option>
            <option>beverage</option>
            

    <input type="submit" value="submit" name="btn-sub-submit">
</form>
</div>
    
</body>
</html>
