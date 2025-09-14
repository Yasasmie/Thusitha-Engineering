<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: white;
            color: black;
            text-align: center;
        }
        .cart-container {
            max-width: 600px;
            margin: 50px auto;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .cart-item img {
            width: 80px;
            border-radius: 5px;
        }
        .quantity {
            display: flex;
            align-items: center;
        }
        .quantity button, .remove-button {
            background: #ffa500;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
        .remove-button {
            background: red;
            color: white;
            margin-left: 10px;
        }
        .buy-button {
            margin-top: 20px;
            background: #ff8c00;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            font-weight: bold;
            color: white;
        }
    </style>
</head>
<body>
    <div class="cart-container">
        <div id="cart-items">
            <div class="cart-item" id="item1">
                <img src="assets/power/INGCO Cordless drill 18V.png" alt="Drill">
                <p><strong>Cordless Drill Kit</strong></p>
                <div class="quantity">
                    <button onclick="changeQuantity('quantity1', -1)">-</button>
                    <span id="quantity1">1</span>
                    <button onclick="changeQuantity('quantity1', 1)">+</button>
                </div>
                <button class="remove-button" onclick="removeItem('item1')">Remove</button>
            </div>
            <div class="cart-item" id="item2">
                <img src="assets/power/INGCO Angle Grinder.png" alt="Grinder">
                <p><strong>Angle Grinder</strong></p>
                <div class="quantity">
                    <button onclick="changeQuantity('quantity2', -1)">-</button>
                    <span id="quantity2">1</span>
                    <button onclick="changeQuantity('quantity2', 1)">+</button>
                </div>
                <button class="remove-button" onclick="removeItem('item2')">Remove</button>
            </div>
            <div class="cart-item" id="item3">
                <img src="assets/power/INGCO Impact Wrench.png" alt="Wrench">
                <p><strong>Impact Wrench</strong></p>
                <div class="quantity">
                    <button onclick="changeQuantity('quantity3', -1)">-</button>
                    <span id="quantity3">1</span>
                    <button onclick="changeQuantity('quantity3', 1)">+</button>
                </div>
                <button class="remove-button" onclick="removeItem('item3')">Remove</button>
            </div>
        </div>
        <button class="remove-button" onclick="removeAllItems()">Remove All</button>
        <button class="buy-button">Buy Now</button>
    </div>

    <script>
        function changeQuantity(id, amount) {
            let quantityElement = document.getElementById(id);
            let quantity = parseInt(quantityElement.innerText);
            if (quantity + amount >= 1) {
                quantityElement.innerText = quantity + amount;
            }
        }
        
        function removeItem(itemId) {
            document.getElementById(itemId).remove();
        }

        function removeAllItems() {
            document.getElementById("cart-items").innerHTML = "";
        }
    </script>
</body>
</html>
