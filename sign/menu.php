<!DOCTYPE html>
<head>
    <title>cafe menu </title>
    <link rel="stylesheet" Href="menu1.css">
    <script>
        //function orderItem(itemName, itemPrice) {
           // const orders = JSON.parse(localStorage.getItem('orders')) || [];
            //orders.push({ name: itemName, price: itemPrice });
            //localStorage.setItem('orders', JSON.stringify(orders));
            alert(`${itemName} has been added to your order!`);
           
        //}
        function goToOrderPage() {
            window.location.href = "order.php"; 
        }
  
    </script>
    
</head>
<body>
    <div class="container">
        <div class="heading">
            <h1>Cafteria menu</h1>
            <div class="menu">
                <div class="food">
                    
                    <h1> Breakfast</h1>
                    <img src="firfr.jpg" alt="">
                    <h2>Firfr</h2>
                    <p>Monday</p>
                    <p>price: 50birr</p>
                    
                    

                </div>
                <div class="food">
                    <h1>lunch</h1>
                    <img src="rice tomato.jpg" alt="" >
                    <h2>rice with tomato sauce</h2>
                    <p>Monday</p>
                    <p>price: 70birr</p>
                
                </div>
                <div class="food">
                    <h1>Dinner</h1>
                    <img src="Alcha shiro.jpg" alt="" class="alcha">
                    <h2>Alcha shiro</h2>
                    <p>Available on monday,saturdayand sunday</p>
                    <p>price: 60birr</p>
                
                </div>
                <div class="food">
                    <img src="makaroni.jpg" alt="">
                    <h2>macaroni</h2>
                    <p>  Only Tuesday</p>
                    <p>price: 55birr</p>
                    
                </div>
                <div class="food">
                    <img src="rice.jpg" alt="">
                    <h2>rice</h2>
                    <p>Monday</p>
                    <p>price: 70birr</p>
                    
                </div>
                <div class="food">
                    <img src="red meat wat.jpg" alt="">
                    <h2>red meat wat</h2>
                    <p>tuesday</p>
                    <p>price: 100birr</p>
                    
                </div>
                <div class="food">
                    <img src="firfr.jpg" alt="">
                    <h2>firfr</h2>
                    <p>wednesday</p>
                    <p>price: 50birr</p>
                    
                </div>
                <div class="food">
                    <img src="kik alcha.jpg" alt="">
                    <h2>kikalcha</h2>
                    <p>Available on tuesday,wednesday thursday,friday,saturday</p>
                    <p>price: 80birr</p>
        
                </div>
                <div class="food">
                    <img src="potato.jpg" alt="">
                    <h2>potato</h2>
                    <p> wednesday</p>
                    <p>price: 85birr</p>
                
                </div>
                <div class="food">
                    <img src="firfr.jpg" alt="">
                    <h2>Firfr</h2>
                    <p>Thursday</p>
                    <p>price: 50birr</p>
            
                </div>
                <div class="food">
                    <img src="shiro wat.jpg" alt="">
                    <h2>shiro wat</h2>
                    <p>Available on tuesday,wednesday thursday,friday,saturday</p>
                    <p>price: 60birr</p>
                    
                </div>
                <div class="food">
                    <img src="red meat wat.jpg" alt="">
                    <h2>red meat wat</h2>
                    <p>Thursday</p>
                    <p>price: 100birr</p>
                    
                </div>
                <div class="food">
                    <img src="firfr.jpg" alt="">
                    <h2>Firfr</h2>
                    <p>Friday</p>
                    <p>price: 50birr</p>
                    
                </div>
                <div class="food">
                    <img src="red  ater kik.jpg" alt="">
                    <h2>red ater kik</h2>
                    <p>Available on tuesday,wednesday thursday,friday,saturday</p>
                    <p>price: 80birr</p>
            
                </div>
                <div class="food">
                    <img src="potato.jpg" alt="">
                    <h2>potato</h2>
                    <p>Friday</p>
                    <p>price: 85birr</p>
            
                </div>
                <div class="food">
                    <img src="rice tomato.jpg" alt="">
                    <h2>rice with tomato sauce</h2>
                    <p>price: 70birr</p>
                    <p>saturday</p>
                    
                </div>
                <div class="food">
                    <img src="Alcha shiro.jpg" alt="">
                    <h2>Alcha shiro</h2>
                    <p>Available on tuesday,wednesday thursday,friday,saturday</p>
                    <p>price: 60birr</p>
                    
                </div>
                
                <div class="food">
                    <img src=" kik Alcha.jpg" alt="">
                    <h2>Alcha</h2>
                    <p>sunday</p>
                    <p>price: 80birr</p>
                    
                </div>
                <div class="food">
                    <img src=" firfr.jpg" alt="">
                    <h2>firfr</h2>
                    <p>sunday</p>
                    <p>price: 50birr</p>
            
                </div>
                <div class="food">
                    <img src="spageti.jpg " alt="">
                    <h2>spageti</h2>
                    <p>sunday</p>
                    <p>price: 40birr</p>
                    
                </div>
                <div class="food">
                    <img src="shiro wat.jpg" alt="">
                    <h2>shiro wat</h2>
                    <p>Available onthe seven days</p>
                    <p>price: 60birr</p>
                    
                </div>
                

                
                
                <div>
        <button onclick="goToOrderPage()" class="btn">Go to order form</button>
    </div>

            
            
            
    </div>
    </div>
    
    </div>
    
       
</body>

    
        
  