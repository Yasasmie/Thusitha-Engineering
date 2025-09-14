<?php
require "connection.php";
session_start();

$userid = $_SESSION["user2"]["id"];

// Fetch user's cart
$cartResult = Database::search("SELECT * FROM `cart` WHERE `user_id` = '$userid'");
$cartData = $cartResult->fetch_assoc();

// Fetch cart items
$cartItemResults = Database::search(
    "SELECT * FROM `cart_item`
     INNER JOIN `product` ON `product`.`product_id` = `cart_item`.`product_product_id`
     WHERE `cart_cart_id` = " . $cartData['cart_id']
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - INGCO</title>
    <link href='https://fonts.googleapis.com/css?family=Bayon' rel='stylesheet'>
    <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
    <link rel="stylesheet" href="checkout.css">
</head>
<body>

<header style="background-color: #FF9400; display: flex; justify-content: space-between; align-items: center; padding: 30px 20px;">
    <div class="logo" style="flex-shrink: 0;">
        <img src="assets/images/logo.png" alt="Logo" style="height: 50px;">
    </div>
    <nav>

    <!-- home -->
        <ul style="list-style: none; display: flex; padding: 0; margin: 0;">
            <li style="margin: 0 40px; position: relative;">
                <a href="#" style="text-decoration: none; color: black; position: relative; padding-bottom: 5px; font-size: 25px; font-family: 'Inter';"
                   onmouseover="this.querySelector('span').style.width='100%';"
                   onmouseout="this.querySelector('span').style.width='0';">
                    HOME
                    <span style="content: ''; position: absolute; left: 50%; bottom: 0; width: 0; height: 2px; background-color: #000000; transition: all 0.3s ease-out; transform: translateX(-50%); display: block;"></span>
                </a>
            </li>
            <li style="margin: 0 40px; position: relative;">
                <a href="index.php" style="text-decoration: none; color: black; position: relative; padding-bottom: 5px; font-size: 25px; font-family: 'Inter';"
                   onmouseover="this.querySelector('span').style.width='100%';"
                   onmouseout="this.querySelector('span').style.width='0';">
                    SHOP
                    <span style="content: ''; position: absolute; left: 50%; bottom: 0; width: 0; height: 2px; background-color: #000000; transition: all 0.3s ease-out; transform: translateX(-50%); display: block;"></span>
                </a>
            </li>
            <li style="margin: 0 40px; position: relative;">
                <a href="contact.php" style="text-decoration: none; color: black; position: relative; padding-bottom: 5px; font-size: 25px; font-family: 'Inter';"
                   onmouseover="this.querySelector('span').style.width='100%';"
                   onmouseout="this.querySelector('span').style.width='0';">
                    CONTACT
                    <span style="content: ''; position: absolute; left: 50%; bottom: 0; width: 0; height: 2px; background-color: #000000; transition: all 0.3s ease-out; transform: translateX(-50%); display: block;"></span>
                </a>
            </li>
            <li style="margin: 0 40px; position: relative;">
                <a href="#" style="text-decoration: none; color: black; position: relative; padding-bottom: 5px; font-size: 25px; font-family: 'Inter';"
                   onmouseover="this.querySelector('span').style.width='100%';"
                   onmouseout="this.querySelector('span').style.width='0';">
                    ABOUT
                    <span style="content: ''; position: absolute; left: 50%; bottom: 0; width: 0; height: 2px; background-color: #000000; transition: all 0.3s ease-out; transform: translateX(-50%); display: block;"></span>
                </a>
            </li>
        </ul>
    </nav>
    <div class="user-cart" style="flex-shrink: 0; margin-right: 5px; position: relative;">
    <a href="cart.php">
        <img src="assets/cart.png" alt="Cart" style="width: 50px; margin-left: 10px;">
    </a>

    <?php 

if (!isset($_SESSION["user"])) {
  header("Location: login.php");
  exit();
}

// Fetch user data based on email from session
$user = $_SESSION["user"];
$user_email = $user["customer_email"];

// Fetch user data from the database
$result = Database::search("SELECT * FROM customer_table WHERE customer_email = '$user_email'");
$user_data = $result->fetch_assoc();

// Check if user data exists
if ($user_data) {
  // Fetch profile picture path from database
  $profile_pic = $user_data['customer_pp'] ?? 'images/default_profile.png'; // Fallback if no profile picture

  // Check if the profile picture exists on the server
  if (!file_exists($profile_pic)) {
      // If not found, use default image
      $profile_pic = 'images/default_profile.png';
  }
} else {
  // If no user data is found, use default image
  $profile_pic = 'images/default_profile.png';
}
?>
<!-- Profile Picture with Dropdown -->
<div style="display: inline-block; position: relative;">
<img src="<?php echo $profile_pic; ?>" 
     onclick="toggleDropdown()" 
     style="width: 45px; height: 45px; margin-left: 10px; border-radius: 50%; cursor: pointer;" 
     alt="Profile Picture">


    <!-- Dropdown Menu -->
    <div id="dropdownMenu" style="display: none; position: absolute; right: 0; top: 60px; background-color: white; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; z-index: 1000;">
        <a href="profile.php" style="display: block; padding: 10px 20px; text-decoration: none; color: black;">View Profile</a>
        <a href="wishlist.php" style="display: block; padding: 10px 20px; text-decoration: none; color: black;">My Wishlist</a>
        <a href="logout.php" style="display: block; padding: 10px 20px; text-decoration: none; color: black;">Logout</a>

    </div>
</div>
</header>

<!-- Cart Table -->
<table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 16px;">
    <thead>
        <tr style="background-color: #FF9400; color: white; margin-top: 10px;">
            <th style="padding: 12px; text-align: center; font-weight: bold; border: 1px solid #ccc; background-color:rgb(0, 0, 0); ">Product</th>
            <th style="padding: 12px; text-align: center; font-weight: bold; border: 1px solid #ccc; background-color:rgb(0, 0, 0);">Price</th>
            <th style="padding: 12px; text-align: center; font-weight: bold; border: 1px solid #ccc; background-color:rgb(0, 0, 0);">Quantity</th>
            <th style="padding: 12px; text-align: center; font-weight: bold; border: 1px solid #ccc; background-color:rgb(0, 0, 0);">Total</th>        </tr>
    </thead>
    <tbody>
        <?php
        while ($cartTable = $cartItemResults->fetch_assoc()) {
            $productName = $cartTable["product_name"];
            $price = $cartTable["price"];
            $qty = $cartTable["quantity"];
            $total = $price * $qty;

            echo "<tr style='background-color: #FF9400; color: #000;'>
                    <td style='padding: 12px; text-align: center; border-bottom: 1px solid #ccc;'>$productName</td>
                    <td style='padding: 12px; text-align: center; border-bottom: 1px solid #ccc;'>Rs. $price</td>
                    <td style='padding: 12px; text-align: center; border-bottom: 1px solid #ccc;'>$qty</td>
                    <td style='padding: 12px; text-align: center; border-bottom: 1px solid #ccc;'>Rs. $total</td>
                </tr>";
        }
        ?>
    </tbody>
</table>

<!-- Checkout Form -->
<section class="hero">
    <div class="overlay">
        <div class="checkout-box">
            <div class="checkout-content">
                <div class="billing-details">
                    <h2>Billing Details</h2>
                    <div class="form-container">
                        <div class="column">
                            <form action="process-checkout.php" method="POST">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" required>
                            
                                <label for="shipping_address">Shipping Address</label>
                                <input type="text" id="shipping_address" name="shipping_address" required>
                            
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" required>
                            
                                <label for="phone">Phone Number</label>
                                <input type="text" id="phone" name="phone" required>
                            
                                <label for="payment">Payment Method</label>
                                <select id="payment" name="payment">
                                    <option value="Cash_on_Delivery">Cash on Delivery</option>
                                    <option value="Bank_Payment">Bank Payment</option>
                                </select>

                                <button class="checkout-btn">Place Order</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="script.js"></script>
</body>
</html>
