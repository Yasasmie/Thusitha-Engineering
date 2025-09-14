<?php 
require "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Thusitha Engineering</title>
    <link rel="stylesheet" href="styles1.css">
    <link href='https://fonts.googleapis.com/css?family=Bayon' rel='stylesheet'>
    <link href='https://fonts.googleapis.com/css?family=Inter' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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
session_start();

if (!isset($_SESSION["user"])) {
  header("Location: login.php");
  exit();
}

// Fetch user data based on email from session
$user = $_SESSION["user"];
$userid = $_SESSION["user2"]["id"];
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

    <section class="hero"></section>

    <section class="contact">
        <div class="contact-description">
            <h2>Contact Us</h2>
        </div>

        <div class="inquiry-form">
            <div class="contact-info">
                <h3>Location:</h3>
                <p>Batapola, Galle Road.</p>
                <p class="map-link">
                    <a href="https://maps.app.goo.gl/A1Hg9T7DrBkw153X9" target="_blank" class="google-map-link">
                        <span class="icon"><i class="fas fa-map-marker-alt"></i></span>
                        View on Google Maps
                    </a>
                </p>
                <h3>
                    <span class="support-icon"><i class="fas fa-users"></i></span>
                    Our Support Team:
                </h3>
                <div class="support-icons-container">
                    <div class="support-icons">
                        <a href="https://wa.me/94742925420" target="_blank" class="social-link">
                            <span class="icon"><i class="fab fa-whatsapp"></i></span>
                        </a>
                        <a href="https://web.facebook.com/people/Thusitha-Engineering/61550271124318/?_rdc=1&_rdr" target="_blank" class="social-link">
                            <span class="icon"><i class="fab fa-facebook-f"></i></span>
                        </a>
                        <a href="https://www.instagram.com/ThusithaEngineering" target="_blank" class="social-link">
                            <span class="icon"><i class="fab fa-instagram"></i></span>
                        </a>
                        <a href="https://maps.app.goo.gl/A1Hg9T7DrBkw153X9" target="_blank" class="social-link">
                            <span class="icon"><i class="fas fa-map-marker-alt"></i></span>
                        </a>
                        <a href="https://www.linkedin.com/company/thusitha-engineering" target="_blank" class="social-link">
                            <span class="icon"><i class="fab fa-linkedin-in"></i></span>
                        </a>
                        <a href="https://www.youtube.com/channel/ThusithaEngineering" target="_blank" class="social-link">
                            <span class="icon"><i class="fab fa-youtube"></i></span>
                        </a>
                    </div>
                </div>
            </div>
            <form onsubmit="return false;" >
                <input type="text" id="name" placeholder="Your Name" required>
                <input type="email" id="email" placeholder="Your Email" required>
                <input type="tel" id="phone" placeholder="Your Phone" required>
                <textarea id="message" placeholder="Your Comment" required></textarea>
                <button onclick="save_message()">Submit</button>

                <p id="form-message"></p>
            </form>
        </div>

        <p id="form-message"></p>


        <div class="comments">
            <h2>Comments</h2>
            <div class="comment-input-container">
                <textarea id="comment-input" placeholder="Leave a comment..."></textarea>
                <button onclick="saveComment()">Post Comment</button>
            </div>

     

            <ul id="comment-list">
            <?php
                $commentsRs = Database::search("SELECT * FROM `comments` INNER JOIN `user` ON `comments`.`user_id` = `user`.`id` WHERE `comments`.`user_id` = '$userid'");
                while ($comments = $commentsRs->fetch_assoc()) {
                    ?>
                    <li>
                    <input type="text" id="comment<?php echo($comments['comments_id'])?>" value="<?php echo($comments["msg"])?> ">
                        
                        <button onclick="updateComment(<?php echo($comments['comments_id'])?>)">Update</button>
                        <button onclick="deleteComment(<?php echo($comments['comments_id'])?>)">Delete</button>
                    </li>
                    <?php
                }
            ?> 
                    
            </ul>
        </div>

        <div class="social-media">
            <h2>Follow Us</h2>
            <div class="social-icons">
                <a href="https://wa.me/94742925420" target="_blank" class="social-link">
                    <span class="icon"><i class="fab fa-whatsapp"></i></span>
                </a>
                <a href="https://web.facebook.com/people/Thusitha-Engineering/61550271124318/?_rdc=1&_rdr#" target="_blank" class="social-link">
                    <span class="icon"><i class="fab fa-facebook-f"></i></span>
                </a>
                <a href="https://www.instagram.com/ThusithaEngineering" target="_blank" class="social-link">
                    <span class="icon"><i class="fab fa-instagram"></i></span>
                </a>
            </div>
        </div>
                


<div style="text-align: center; margin: 20px;">
    <form action="downloadd_report.php" method="post">
        <button type="submit" style="
            background: linear-gradient(to right, #00c853, #00e676);
            color: white;
            padding: 12px 24px;
            font-size: 18px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0, 230, 118, 0.4);
            transition: background 0.3s ease;
        ">Download Report</button>
    </form>
</div>

    
        

    </section>

    <script src="script1.js"></script>
    <script src="script.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

</body>
</html>