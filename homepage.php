<?php
session_start();
// Include your database connection
require_once 'config.php';

// Fetch special item from database
$special_query = "SELECT * FROM menu_items WHERE is_special = TRUE LIMIT 1";
$special_result = mysqli_query($conn, $special_query);
$special = mysqli_fetch_assoc($special_result);

// Fetch featured menu items
$featured_query = "SELECT * FROM menu_items WHERE is_available = TRUE LIMIT 3";
$featured_result = mysqli_query($conn, $featured_query);

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$username = $_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Flavor Forge</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #0a0a0a;
            color: #f2f2f2;
        }
        
        /* Navigation Bar - Flavor Forge Style */
        .navbar {
            background: #000;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #ff8800;
            box-shadow: 0 5px 0 #ff8800;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .logo a {
            color: #ff8800;
            font-size: 28px;
            font-weight: bold;
            text-decoration: none;
            text-shadow: 0 0 8px #ff8800aa;
            border-left: 4px solid #ff8800;
            padding-left: 15px;
        }
        
        .nav-links {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 40px;
            background: #1a1a1a;
            transition: 0.2s;
            font-weight: 600;
            font-size: 1rem;
            border: 1px solid transparent;
        }
        
        .nav-links a:hover {
            background: #ff8800;
            color: black;
            transform: scale(1.05);
            border-color: #ff8800;
        }
        
        /* Cart Icon */
        .cart-icon {
            color: white;
            font-size: 20px;
            position: relative;
            background: #1a1a1a;
            padding: 8px 15px;
            border-radius: 40px;
        }
        
        .cart-count {
            position: absolute;
            top: -5px;
            right: 0px;
            background: #ff8800;
            color: black;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            font-weight: bold;
        }
        
        /* Auth Buttons */
        .auth-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-left: 10px;
        }
        
        .btn-login, .btn-register, .btn-logout {
            padding: 8px 20px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 0.95rem;
        }
        
        .btn-login {
            background: transparent;
            color: white;
            border: 2px solid #ff8800;
        }
        
        .btn-login:hover {
            background: #ff8800;
            color: black;
            transform: scale(1.05);
        }
        
        .btn-register {
            background: white;
            color: black;
            border: 2px solid white;
        }
        
        .btn-register:hover {
            background: #ff8800;
            border-color: #ff8800;
            transform: scale(1.05);
        }
        
        .btn-logout {
            background: #ff8800;
            color: black;
            border: 2px solid #ff8800;
        }
        
        .btn-logout:hover {
            background: white;
            border-color: white;
            transform: scale(1.05);
        }
        
        .user-greeting {
            color: #ff8800;
            margin-right: 10px;
            font-weight: 600;
            background: #1a1a1a;
            padding: 8px 20px;
            border-radius: 40px;
            border: 1px solid #ff8800;
        }
        
        .user-greeting i {
            margin-right: 5px;
            color: #ff8800;
        }
        
        /* Hero Section */
        .hero {
            text-align: center;
            padding: 100px 20px;
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://images.pexels.com/photos/376464/pexels-photo-376464.jpeg?auto=compress&cs=tinysrgb&w=1600');
            background-size: cover;
            background-position: center;
            color: white;
            border-bottom: 3px solid #ff8800;
        }
        
        .hero h1 {
            font-size: 4rem;
            color: #ff8800;
            text-shadow: 0 0 15px #ff8800aa;
            border-left: 6px solid #ff8800;
            display: inline-block;
            padding-left: 30px;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 1.5rem;
            margin-bottom: 30px;
            color: #f2f2f2;
        }
        
        .rating-badge {
            background: #ff8800;
            color: black;
            font-weight: bold;
            padding: 0.5rem 2rem;
            border-radius: 40px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.3rem;
            margin-bottom: 20px;
        }
        
        .btn-order {
            display: inline-block;
            padding: 15px 40px;
            background: #ff8800;
            color: black;
            text-decoration: none;
            border-radius: 40px;
            font-size: 1.2rem;
            font-weight: 800;
            transition: 0.3s;
            border: 2px solid #ff8800;
        }
        
        .btn-order:hover {
            background: white;
            transform: scale(1.05);
            box-shadow: 0 0 20px #ff8800;
        }
        
        /* Featured Section */
        .featured {
            padding: 60px 5%;
            max-width: 1300px;
            margin: 0 auto;
        }
        
        .featured h2 {
            font-size: 2.5rem;
            margin-bottom: 40px;
            border-bottom: 3px solid #ff8800;
            padding-bottom: 0.5rem;
            display: inline-block;
            color: white;
        }
        
        .featured-items {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        
        .card {
            background: #1c1c1c;
            border: 1px solid #ff8800;
            border-radius: 2rem;
            padding: 1.5rem;
            box-shadow: 0 10px 0 #0f0f0f;
            transition: 0.3s;
            text-align: center;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 0 #0f0f0f, 0 0 30px #ff880066;
        }
        
        .card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 1.5rem;
            border: 2px solid #ff8800;
            margin-bottom: 1rem;
        }
        
        .card h3 {
            color: #ff8800;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }
        
        .card p {
            color: #ccc;
            margin-bottom: 1rem;
            line-height: 1.6;
        }
        
        .price-tag {
            color: #ff8800;
            font-weight: 700;
            font-size: 2rem;
            display: block;
            margin: 1rem 0;
        }
        
        .card-btn {
            background: #ff8800;
            color: black;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 40px;
            font-weight: 800;
            cursor: pointer;
            width: 100%;
            font-size: 1.1rem;
            transition: 0.3s;
        }
        
        .card-btn:hover {
            background: white;
            transform: scale(1.02);
        }
        
        /* Features Section */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            padding: 60px 5%;
            background: #111;
            border-top: 3px solid #ff8800;
            border-bottom: 3px solid #ff8800;
        }
        
        .feature-item {
            text-align: center;
            padding: 30px;
            background: #1c1c1c;
            border-radius: 2rem;
            border: 1px solid #ff8800;
        }
        
        .feature-item i {
            font-size: 3rem;
            color: #ff8800;
            margin-bottom: 20px;
        }
        
        .feature-item h3 {
            color: #ff8800;
            margin-bottom: 10px;
            font-size: 1.5rem;
        }
        
        .feature-item p {
            color: #ccc;
        }
        
        /* Footer */
        .footer {
            text-align: center;
            padding: 40px;
            background: #000;
            color: #aaa;
            border-top: 3px solid #ff8800;
        }
        
        .footer i {
            color: #ff8800;
            margin: 0 5px;
        }
        
        .footer-links {
            margin-top: 20px;
        }
        
        .footer-links a {
            color: #ff8800;
            text-decoration: none;
            margin: 0 15px;
        }
        
        .footer-links a:hover {
            text-decoration: underline;
        }
        
        /* Responsive Design */
        @media (max-width: 968px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }
            
            .nav-links {
                justify-content: center;
            }
            
            .hero h1 {
                font-size: 3rem;
            }
            
            .hero p {
                font-size: 1.2rem;
            }
        }
        
        @media (max-width: 768px) {
            .auth-buttons {
                margin-left: 0;
                margin-top: 10px;
            }
            
            .user-greeting {
                display: block;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="logo">
            <a href="index.php"><i class="fas fa-fire"></i> Flavor Forge</a>
        </div>
        
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="about.php">About</a>
            <a href="booking.php">Booking</a>
            <a href="rateus.php">Rate Us</a>
            <a href="contact.php">Contact</a>
            
            <!-- Cart Icon -->
            <a href="cart.php" class="cart-icon">
                <i class="fas fa-shopping-cart"></i>
                <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                    <span class="cart-count"><?php echo count($_SESSION['cart']); ?></span>
                <?php endif; ?>
            </a>
            
            <!-- Authentication Buttons -->
            <div class="auth-buttons">
                <?php if($isLoggedIn): ?>
                    <!-- Show when user is logged in -->
                    <span class="user-greeting">
                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($username); ?>
                    </span>
                    <a href="logout.php" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                <?php else: ?>
                    <!-- Show when user is not logged in -->
                    <a href="login.php" class="btn-login">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="register.php" class="btn-register">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="rating-badge">
            <i class="fas fa-star"></i> 4.8 (1.2k reviews)
        </div>
        <h1>🔥 FLAVOR FORGE</h1>
        <p>modern grill & bar · craft your taste</p>
        <a href="menu.php" class="btn-order">VIEW OUR MENU</a>
    </section>
    
    <!-- Featured Items Section -->
    <section class="featured">
        <h2>✨ CHEF'S SPECIAL</h2>
        <div class="featured-items">
            <?php if($special): ?>
                <!-- Display special item from database -->
                <div class="card">
                    <img src="https://images.pexels.com/photos/376464/pexels-photo-376464.jpeg?auto=compress&cs=tinysrgb&w=400" alt="<?php echo $special['item_name']; ?>">
                    <h3><?php echo $special['item_name']; ?></h3>
                    <p><?php echo $special['description']; ?></p>
                    <span class="price-tag">$<?php echo number_format($special['price'], 2); ?></span>
                    <?php if($isLoggedIn): ?>
                        <button class="card-btn" onclick="orderItem('<?php echo $special['item_name']; ?>')">
                            <i class="fas fa-fire"></i> ORDER NOW
                        </button>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <!-- Default special item -->
                <div class="card">
                    <img src="https://images.pexels.com/photos/376464/pexels-photo-376464.jpeg?auto=compress&cs=tinysrgb&w=400" alt="Orange Glaze Steak">
                    <h3>ORANGE GLAZE STEAK</h3>
                    <p>Char-grilled beef with citrus-chipotle butter, served with roasted roots.</p>
                    <span class="price-tag">$34.90</span>
                    <?php if($isLoggedIn): ?>
                        <button class="card-btn" onclick="orderItem('Orange Glaze Steak')">
                            <i class="fas fa-fire"></i> ORDER NOW
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <!-- Additional featured items from database -->
            <?php 
            if(isset($featured_result) && mysqli_num_rows($featured_result) > 0):
                while($item = mysqli_fetch_assoc($featured_result)):
            ?>
            <div class="card">
                <img src="https://images.pexels.com/photos/376464/pexels-photo-376464.jpeg?auto=compress&cs=tinysrgb&w=400" alt="<?php echo $item['item_name']; ?>">
                <h3><?php echo $item['item_name']; ?></h3>
                <p><?php echo $item['description']; ?></p>
                <span class="price-tag">$<?php echo number_format($item['price'], 2); ?></span>
                <?php if($isLoggedIn): ?>
                    <button class="card-btn" onclick="orderItem('<?php echo $item['item_name']; ?>')">
                        <i class="fas fa-fire"></i> ORDER NOW
                    </button>
                <?php endif; ?>
            </div>
            <?php 
                endwhile;
            endif; 
            ?>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="features">
        <div class="feature-item">
            <i class="fas fa-clock"></i>
            <h3>Fast Delivery</h3>
            <p>30 minutes or it's free</p>
        </div>
        <div class="feature-item">
            <i class="fas fa-fire"></i>
            <h3>Fresh Grilled</h3>
            <p>Prepared right before you</p>
        </div>
        <div class="feature-item">
            <i class="fas fa-award"></i>
            <h3>Premium Quality</h3>
            <p>Only the best ingredients</p>
        </div>
        <div class="feature-item">
            <i class="fas fa-phone-alt"></i>
            <h3>24/7 Support</h3>
            <p>Always here to help</p>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <p><i class="fas fa-fire"></i> FLAVOR FORGE · GRILL & BAR <i class="fas fa-fire"></i></p>
        <p>taste the fire · craft your flavor</p>
        <div class="footer-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="menu.php">Menu</a>
            <a href="contact.php">Contact</a>
        </div>
        <p style="margin-top: 20px;">© 2024 Flavor Forge. All rights reserved.</p>
    </footer>

    <script>
        function orderItem(itemName) {
            alert('✨ ' + itemName + ' added to your order! Our chef will prepare it with love ✨');
        }
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if(target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>
</body>
</html>