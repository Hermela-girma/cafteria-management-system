<?php
// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'cafe', '3307');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submission for adding/updating
 
    if (isset($_POST['create'])) {
        // Add new menu item
        $item_name = $_POST['item_name'];
        $description = $_POST['description'];
        $price = $_POST['price'];

        $sql = "INSERT INTO menu (item_name, description, price) VALUES ('$item_name', '$description', '$price')";
        mysqli_query($conn, $sql);
    } elseif (isset($_POST['update'])) {
        // Update existing menu item
        $menu_id = $_POST['menu_id'];
        $item_name = $_POST['item_name'];
        $description = $_POST['description'];
        $price = $_POST['price'];

        $sql = "UPDATE menu SET item_name='$item_name', description='$description', price='$price' WHERE menu_id='$menu_id'";
        mysqli_query($conn,$sql);
    
} elseif (isset($_POST['delete'])) {

        $menu_id = $_POST['menu_id'];
        $sql = "DELETE FROM menu WHERE menu_id='$menu_id'";
        if (mysqli_query($conn, $sql)) {
            echo "Menu item deleted successfully.";
        } else {
            echo "Error deleting item: " . mysqli_error($conn);
        }
    } 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Menu Items</title>
    <link rel="stylesheet" href="menumanage.css">
</head>
<body>
    
    <h1>Manage Menu Items</h1>

    <!-- Form to add/update menu item -->
    <h2>Add/Update Menu Item</h2>
    <div class="menu1">
        <form method="POST" action="manage_menu.php">
            <input type="hidden" name="menu_id" id="menu_id"> 
            <input type="text" name="item_name" id="item_name" placeholder="Item Name" required>
            <input type="text" name="description" id="description" placeholder="Description" required>
            <input type="number" name="price" step="0.01" id="price" placeholder="Price" required>
            <button type="submit" value="Add Item" name="create">Add Item</button>
            <button type="submit" value="Update Item" name="update">Update Item</button>
        </form>
    </div>


    <?php
    
    $result = mysqli_query($conn, "SELECT * FROM menu");


    echo "<h2>Menu Items</h2>";
    echo "<table border='1'>";
    echo "<tr><th>Item Name</th><th>Description</th><th>Price</th><th>Actions</th></tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['item_name'] . "</td>";
        echo "<td>" . $row['description'] . "</td>";
        echo "<td>" . $row['price'] . "</td>";
        echo "<td>
        <button onclick=\"editItem('" . $row['menu_id'] . "', '" . htmlspecialchars($row['item_name'], ENT_QUOTES) . "', '" . htmlspecialchars($row['description'], ENT_QUOTES) . "', '" . $row['price'] . "')\">Edit</button>";




                
            echo "<form method='POST' style='display:inline;'>
                    <input type='hidden' name='menu_id' value='" . $row['menu_id'] . "'>
                    <button type='submit' name='delete'>Delete</button> <!-- This button has the name 'delete' -->
                  </form>";
        

        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
    ?>
    

    <script>
        function editItem(id, item_name, description, price) {
            document.getElementById('menu_id').value = menu_id;
            document.getElementById('item_name').value = item_name;
            document.getElementById('description').value = description;
            document.getElementById('price').value = price;
        }
    </script>
</body>
</html>