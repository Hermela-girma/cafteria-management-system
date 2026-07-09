<?php
include('pay.php');
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link rel="stylesheet" href="payment.css">
</head>
<body>
    <div class="container">
        <h2>Payment Details</h2>
        <form method="POST" action="payment.php">
            
            <div class="form-group">
                <label for="payment_method">Payment Method </label>
                <select id="payment_method" name="payment_method">
                    <option>select method</option>
                    <option>cash</option>
                    <option>card</option>
                </select>
            </div>
            <div class="form-group">
                <label for="amount">Amount ($):</label>
                <input type="number" id="Amount" name="Amount" required placeholder="Enter Amount" min="0">
            </div>
            <div class="form-group">
                <label for="student name">Student name</label>
                <input type="text" id="student_name" name="student_name" required placeholder="Enter student name">
            </div>
            <div class="form-group">
            <label for="Payment Date">Payment Date</label>
            <input type="text" id="payment_date" name="payment_date" required placeholder="Enter Payment Date">
        </div>
            <div class="form-group">
                <label for="Item name">Item name</label>
                <select id="item" name="item" required onchange="updatePrice()">
                    <option>Select Item</option>
                    <option >firfr</option>
                    <option>macaroni</option>
                    <option>rice with tomato sauce</option>
                    <option>rice</option>
                    <option>kikalcha</option>
                    <option>shirowat</option>
                    <option>red ater kik</option>
                    <option>Alicha shiro</option>
                    <option>spageti</option>
                    <option>red meat wat</option>
                    <option>potato</option>

                    
                </select>
                
                    
            </div>
            <input type="submit" value="Submit Payment" name="submit">
        </form>
    </div>
    
</body>
</html>