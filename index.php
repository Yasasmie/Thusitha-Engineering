<?php
require "connection.php";
session_start(); // Start session to track user status
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tool Store</title>
  <link rel="stylesheet" href="styles.css" />
  <link href='https://fonts.googleapis.com/css?family=Bayon' rel='stylesheet'>
  <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
  <script defer src="script.js"></script>

</head>

<body style="overflow-x:hidden">

<!-- Navbar with Inline CSS -->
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
                <a href="#" style="text-decoration: none; color: black; position: relative; padding-bottom: 5px; font-size: 25px; font-family: 'Inter';"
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
    if (isset($_SESSION["user"])) {
        $user = $_SESSION["user"];
        $user_email = $user["customer_email"];
        // Fetch user data from the database
        $result = Database::search("SELECT * FROM customer_table WHERE customer_email = '$user_email'");
        $user_data = $result->fetch_assoc();

        // Check if user data exists
        if ($user_data) {
            // Fetch profile picture path from database
            $profile_pic = $user_data['customer_pp'] ?? 'https://img.icons8.com/?size=100&id=7819&format=png&color=000000'; // Fallback if no profile picture
        }
    } else {
        $profile_pic = 'https://img.icons8.com/?size=100&id=7819&format=png&color=000000';
    }
    ?>
    <!-- Profile Picture with Dropdown -->
    <div style="display: inline-block; position: relative;">
    <img src="<?php echo $profile_pic; ?>" 
         onclick="toggleDropdown()" 
         style="width: 47px; height: 47px; margin-left: 10px; border-radius: 50%; cursor: pointer; margin-bottom: 2px;" 
         alt="Profile Picture">

        <!-- Dropdown Menu -->
        <div id="dropdownMenu" style="display: none; position: absolute; right: 0; top: 60px; background-color: white; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; z-index: 1000;">
            <?php if (isset($_SESSION["user"])): ?>
                <a href="profile.php" style="display: block; padding: 10px 20px; text-decoration: none; color: black;">View Profile</a>
                <a href="wishlist.php" style="display: block; padding: 10px 20px; text-decoration: none; color: black;">My Wishlist</a>
                <a href="logout.php" style="display: block; padding: 10px 20px; text-decoration: none; color: black;">Logout</a>
            <?php else: ?>
                <a href="login.php" style="display: block; padding: 10px 20px; text-decoration: none; color: black;">Login</a>
            <?php endif; ?>
        </div>
    </div>
    </header>

  <section class="banner">
    <h1>THE WORLD IN YOUR HANDS</h1>
  </section>

  <section class="products">
    <h2>OUR PRODUCTS</h2>
    <div class="product-grid">
      <?php
      $products = Database::search("SELECT * FROM `product`");
      while ($product = $products->fetch_assoc()) {
      ?>
        <div class="product">
          <img src="<?php echo ($product["img"]) ?>" alt="Product" />
          <p><strong><?php echo ($product["product_name"]) ?></strong></p>
          <p class="price">Rs. <?php echo ($product["price"]) ?>.00</p>
          <button class="add-to-cart" onclick="addToCart(<?php echo ($product['product_id']) ?>)">Add to Cart</button>
          <button class="add-to-wishlist" onclick="addToWishList(<?php echo ($product['product_id']) ?>)">Add to Wishlist</button>

          <!-- ⭐ Rating hearts -->
          <div class="rating">
            <?php
            $review_rs = Database::search("SELECT FLOOR(AVG(`review_value`)) AS average_review
                FROM `reviews`
                WHERE `product_product_id` = '".$product["product_id"]."'
                ");
            $rew = $review_rs->fetch_assoc();

            $red_count = $rew["average_review"];
            $gray_count = 5 - $rew["average_review"];

            for ($i=1; $i <= $red_count; $i++) { 
            ?>
              <i class="filled"  >&#10084;</i>
            <?php
            }

            for ($j=$red_count+1; $j <= $red_count+$gray_count; $j++) { 
            ?>
              <i   >&#10084;</i>
            <?php
            }
            ?>
          </div>
        </div>
      <?php
      }
      ?>
    </div>
  </section>
  
  <div style="text-align: center; margin: 20px;">
    <form action="download_report.php" method="post">
        <button type="submit" style="background: linear-gradient(to right, #00c853, #00e676); color: white; padding: 12px 24px; font-size: 18px; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; box-shadow: 0 4px 10px rgba(0, 230, 118, 0.4); transition: background 0.3s ease;">Download Ratings Report</button>
    </form>
  </div>

  <script>
    function goToCategory(selectElement) {
      const value = selectElement.value;
      if (value) {
        window.location.href = value;
      }
    }

    document.querySelectorAll(".add-to-wishlist").forEach(button => {
      button.addEventListener("click", () => {
        if (!<?php echo isset($_SESSION["user"]) ? 'true' : 'false'; ?>) {
            alert("You need to log in first!");
            window.location.href = "login.php"; 
        } else {
            alert("Added to wishlist!");
        }
      });
    });

    document.querySelectorAll(".add-to-cart").forEach(button => {
      button.addEventListener("click", () => {
        if (!<?php echo isset($_SESSION["user"]) ? 'true' : 'false'; ?>) {
            alert("You need to log in first!");
            window.location.href = "login.php"; 
        } else {
            alert("Added to cart!");
        }
      });
    });

    function toggleDropdown() {
        var dropdown = document.getElementById("dropdownMenu");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }

    document.addEventListener("click", function(event) {
        var dropdown = document.getElementById("dropdownMenu");
        var profileImg = event.target.closest("img");
        if (!event.target.closest("#dropdownMenu") && !profileImg) {
            dropdown.style.display = "none";
        }
    });
  </script>

  <script src="script.js"></script>
</body>
</html>
