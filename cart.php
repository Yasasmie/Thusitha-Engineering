<?php 
  require "connection.php";
  session_start();
  $userid=$_SESSION["user2"]["id"]; ?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>cart</title>
  <link href='https://fonts.googleapis.com/css?family=Bayon' rel='stylesheet'>
<link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
  <style>
    body {
      margin: 0;
    padding: 0;
}
  
  
  h1 {
    text-align: center;
    margin-top: 30px;
  }

  .cart-container {
    margin: 30px auto;
    width: 80%;
    background: #ffffff;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 10px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 30px;
  }

  th, td {
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #ddd;
  }

  thead {
    background-color: #ff9800;
    color: #ffffff;
  }

  tr:nth-child(even) {
    background-color: #f9f9f9;
  }

  button {
    background-color: transparent;
    color: #ff9800;
    border: none;
    cursor: pointer;
    font-weight: bold;
  }

  button:hover {
    color: red;
    text-decoration: underline;
  }

  .cart-total {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    margin-top: 20px;
    gap: 20px;
    padding-right: 20px;
    font-size: 18px;
  }

  .cart-total h3 {
    margin: 0;
  }

  .cart-total a {
    padding: 10px 30px;
    background-color: #ff9800;
    color: white;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
  }

  .cart-total a:hover {
    background-color: #ffd000;
    color: black;
  }

</style>


</head>



<body>
  <!-- menu -->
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
  <div style="text-align: center; margin: 20px;">
    <form action="downloadcart_report.php" method="post">
        <button type="submit" style="
            background: linear-gradient(to right, #ff9800, #ffc107);
            color: white;
            padding: 12px 24px;
            font-size: 18px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(255, 152, 0, 0.4);
            transition: background 0.3s ease;
        ">Download Cart Report</button>
    </form>
</div>



  <h1>Your cart</h1>

  <div class="cart-container">
    <table>
      <thead>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Total</th>
          <th>remove</th>

        </tr>
      </thead>
      <tbody>

        <?php
      

        $cartRs = Database::search("SELECT * FROM `cart` 
                          INNER JOIN `cart_item` ON `cart`.`cart_id` = `cart_item`.`cart_cart_id` 
                          INNER JOIN `product` ON `product`.`product_id` = `cart_item`.`product_product_id`
                          WHERE `cart`.`user_id` = '$userid'");

        $count = $cartRs->num_rows;

        if($count > 0){

          
        $finalTot = 0;

        for ($i = 0; $i < $count; $i++) {

          $cartData = $cartRs->fetch_assoc();  

          $tot = $cartData["price"] * $cartData["quantity"];

          $finalTot = $finalTot + $tot;

        ?>

          <tr>
            <td><?php echo($cartData["product_name"]); ?></td>
            <td><?php echo('$'.$cartData["price"]); ?></td>
            <td><?php echo($cartData["quantity"]); ?></td>
            <td><?php echo('$'.$tot); ?></td>
            <td> <button onclick = "remove_item(<?php echo $cartData ['cart_item_id'] ?>)" >  remove</button></td>
          </tr>

        <?php

        }

        ?>





      </tbody>
    </table>

    <div class="cart-total">
      <h3>Total: $ <?php echo($finalTot); ?></h3>
      <a href="checkout.php">Proceed to Checkout</a>
    </div>
  </div>
  
  <?php

        }
      

      ?>


<script src = "script.js">



  

</script>
</body>

</html>