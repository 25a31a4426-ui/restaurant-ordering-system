<?php
session_start();
// Include database configuration
require_once 'config.php';

// Initialize variables
$message = '';
$messageType = '';
$rating = 0;
$review = '';
$averageRating = 4.8; // Default average rating
$totalReviews = 1247; // Default total reviews

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);

// Handle rating submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_rating'])) {
    // Check if user is logged in
    if (!$isLoggedIn) {
        $message = '<p style="color:#ff8800; text-align:center;">⚠️ Please <a href="login.php" style="color:#ff8800; font-weight:bold;">login</a> to submit a rating</p>';
        $messageType = 'error';
    } else {
        // Get and sanitize form data
        $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
        $review = isset($_POST['review']) ? mysqli_real_escape_string($conn, trim($_POST['review'])) : '';
        $user_id = $_SESSION['user_id'];
        
        // Validate rating
        if ($rating < 1 || $rating > 5) {
            $message = '<p style="color:#ff8800; text-align:center;">⚠️ Please select a rating (1-5 stars)</p>';
            $messageType = 'error';
        } else {
            // Check if ratings table exists, create if not
            $create_table_query = "CREATE TABLE IF NOT EXISTS ratings (
                rating_id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
                review TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
            )";
            mysqli_query($conn, $create_table_query);
            
            // Check if user has already rated
            $check_query = "SELECT rating_id FROM ratings WHERE user_id = '$user_id'";
            $check_result = mysqli_query($conn, $check_query);
            
            if (mysqli_num_rows($check_result) > 0) {
                // Update existing rating
                $update_query = "UPDATE ratings SET rating = '$rating', review = '$review', created_at = CURRENT_TIMESTAMP WHERE user_id = '$user_id'";
                if (mysqli_query($conn, $update_query)) {
                    $ratingText = getRatingText($rating);
                    $message = '<p style="color:#ff8800; text-align:center;">✅ Thank you for updating your ' . $ratingText . ' rating' . 
                              (!empty($review) ? ' and review' : '') . '! We appreciate your feedback.</p>';
                    $messageType = 'success';
                }
            } else {
                // Insert new rating
                $insert_query = "INSERT INTO ratings (user_id, rating, review) VALUES ('$user_id', '$rating', '$review')";
                if (mysqli_query($conn, $insert_query)) {
                    $ratingText = getRatingText($rating);
                    $message = '<p style="color:#ff8800; text-align:center;">✅ Thank you for your ' . $ratingText . ' rating' . 
                              (!empty($review) ? ' and review' : '') . '! We appreciate your feedback.</p>';
                    $messageType = 'success';
                }
            }
            
            // Calculate new average rating
            $avg_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total FROM ratings";
            $avg_result = mysqli_query($conn, $avg_query);
            if ($avg_result && mysqli_num_rows($avg_result) > 0) {
                $avg_data = mysqli_fetch_assoc($avg_result);
                $averageRating = round($avg_data['avg_rating'], 1);
                $totalReviews = $avg_data['total'];
            }
        }
    }
}

// Helper function to get rating text
function getRatingText($rating) {
    switch($rating) {
        case 1: return 'Poor';
        case 2: return 'Fair';
        case 3: return 'Good';
        case 4: return 'Very Good';
        case 5: return 'Excellent';
        default: return '';
    }
}

// Get user's previous rating if logged in
$userRating = 0;
$userReview = '';
if ($isLoggedIn) {
    $user_id = $_SESSION['user_id'];
    $user_rating_query = "SELECT rating, review FROM ratings WHERE user_id = '$user_id'";
    $user_rating_result = mysqli_query($conn, $user_rating_query);
    if ($user_rating_result && mysqli_num_rows($user_rating_result) > 0) {
        $user_data = mysqli_fetch_assoc($user_rating_result);
        $userRating = $user_data['rating'];
        $userReview = $user_data['review'];
    }
}

// Get recent reviews
$reviews_query = "SELECT r.*, u.username, u.full_name FROM ratings r 
                  JOIN users u ON r.user_id = u.user_id 
                  ORDER BY r.created_at DESC LIMIT 5";
$reviews_result = mysqli_query($conn, $reviews_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rate us | flavor forge</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',Roboto,sans-serif; }
        body { background:#0a0a0a; color:#f2f2f2; padding:20px; display:flex; justify-content:center; }
        .page { max-width:1300px; width:100%; background:#111; border-radius:2rem 2rem 1rem 1rem; box-shadow:0 20px 40px rgba(0,0,0,0.8), 0 0 0 1px #f80 inset; padding:2rem; }
        
        /* Navigation */
        .top-nav { background:#000; padding:1rem 2rem; border-radius:60px; display:flex; flex-wrap:wrap; justify-content:center; align-items:center; gap:1.8rem; margin-bottom:2.5rem; border:1px solid #ff8800; box-shadow:0 5px 0 #ff8800; }
        .top-nav a { color:white; text-decoration:none; font-weight:600; font-size:1.2rem; padding:0.4rem 1rem; border-radius:40px; background:#1a1a1a; transition:0.2s; }
        .top-nav a:hover { background:#ff8800; color:black; transform:scale(1.05); }
        
        .user-greeting { color:#ff8800; font-weight:600; background:#1a1a1a; padding:0.4rem 1rem; border-radius:40px; border:1px solid #ff8800; }
        
        h1 { color:#ff8800; font-size:3rem; text-shadow:0 0 8px #ff8800aa; border-left:6px solid #ff8800; padding-left:1.5rem; margin-bottom:2rem; }
        
        /* Rating Stats */
        .rating-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }
        
        .stat-item {
            text-align: center;
            background: #1c1c1c;
            padding: 2rem;
            border-radius: 2rem;
            border: 1px solid #ff8800;
            min-width: 200px;
        }
        
        .stat-value {
            font-size: 3rem;
            font-weight: bold;
            color: #ff8800;
        }
        
        .stat-label {
            color: #ccc;
            font-size: 1.1rem;
            margin-top: 0.5rem;
        }
        
        /* Rating Box */
        .rate-box { background:#1c1c1c; border-radius:2rem; padding:2.5rem; text-align:center; border:2px dashed #ff8800; max-width:600px; margin:2rem auto; }
        .stars { display: inline-block; }
        .stars i { font-size:3rem; color:#ff8800; margin:0 0.2rem; cursor:pointer; transition:0.2s; }
        .stars i:hover { color:white; transform:scale(1.2); }
        .rating-value { color:#ff8800; font-size:1.5rem; margin:1rem 0; }
        .rate-btn { background:#ff8800; border:none; border-radius:60px; padding:0.8rem 3rem; font-size:1.5rem; margin-top:1.5rem; font-weight:bold; color:black; cursor:pointer; transition:0.2s; }
        .rate-btn:hover:not(:disabled) { background:white; transform:scale(1.05); }
        .rate-btn:disabled { background:#666; cursor:not-allowed; opacity:0.5; }
        
        /* Review Form */
        .rating-form textarea { 
            width:100%; 
            background:#000; 
            border:2px solid #ff8800; 
            border-radius:1.5rem; 
            padding:1rem; 
            color:white; 
            font-size:1rem; 
            margin:1rem 0; 
            resize:vertical; 
            font-family: 'Segoe UI', Roboto, sans-serif;
        }
        .rating-form textarea:focus { outline: none; border-color: white; }
        
        /* Message Styles */
        #rateMessage { color:#ff8800; margin-top:1rem; text-align:center; font-size:1.2rem; }
        .message { padding:1rem; border-radius:40px; margin:1rem 0; text-align:center; }
        .message.success { background:#1c3b1c; border:2px solid #ff8800; color:#ff8800; }
        .message.error { background:#3b1c1c; border:2px solid #ff8800; color:#ff8800; }
        
        /* Recent Reviews */
        .reviews-section {
            margin-top: 4rem;
        }
        
        .reviews-section h2 {
            color: #ff8800;
            font-size: 2rem;
            margin-bottom: 2rem;
            border-bottom: 3px solid #ff8800;
            padding-bottom: 0.5rem;
            display: inline-block;
        }
        
        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .review-card {
            background: #1c1c1c;
            border: 1px solid #ff8800;
            border-radius: 2rem;
            padding: 1.5rem;
            transition: 0.3s;
        }
        
        .review-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px #ff880033;
        }
        
        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .reviewer-name {
            color: #ff8800;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .review-stars {
            color: #ff8800;
        }
        
        .review-stars i {
            margin-right: 2px;
        }
        
        .review-text {
            color: #ccc;
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        .review-date {
            color: #666;
            font-size: 0.9rem;
            text-align: right;
        }
        
        .footer-note { text-align:center; margin-top:3rem; color:#aaa; }
        
        /* Login Prompt */
        .login-prompt {
            background: #1c1c1c;
            border: 2px solid #ff8800;
            padding: 2rem;
            text-align: center;
            border-radius: 2rem;
            margin: 2rem 0;
        }
        .login-prompt a {
            color: #ff8800;
            font-weight: bold;
            text-decoration: none;
        }
        .login-prompt a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .top-nav {
                gap: 1rem;
            }
            h1 {
                font-size: 2.5rem;
            }
            .rating-stats {
                gap: 1rem;
            }
            .stat-item {
                padding: 1rem;
                min-width: 150px;
            }
        }
    </style>
</head>
<body>
<div class="page">
    <!-- Navigation -->
    <nav class="top-nav">
        <a href="index.php">Home</a>
        <a href="aboutus.php">About</a>
        <a href="menu.php">Menu</a>
        <a href="booking.php">Booking</a>
        <a href="rateus.php">Rate us</a>
        <a href="contact.php">Contact</a>
        
        <?php if($isLoggedIn): ?>
            <span class="user-greeting">
                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?>
            </span>
            <a href="logout.php" style="background:#ff8800; color:black;">LOGOUT</a>
        <?php else: ?>
            <a href="login.php" style="background:#ff8800; color:black;">LOGIN</a>
            <a href="register.php" style="background:white; color:black;">REGISTER</a>
        <?php endif; ?>
    </nav>

    <h1>⭐ rate your experience</h1>
    
    <!-- Rating Statistics -->
    <div class="rating-stats">
        <div class="stat-item">
            <div class="stat-value"><?php echo $averageRating; ?></div>
            <div class="stat-label">average rating</div>
            <div class="stars" style="font-size:1.2rem; margin-top:0.5rem;">
                <?php
                $fullStars = floor($averageRating);
                $halfStar = ($averageRating - $fullStars) >= 0.5;
                for($i = 1; $i <= 5; $i++) {
                    if($i <= $fullStars) {
                        echo '<i class="fas fa-star"></i>';
                    } elseif ($i == $fullStars + 1 && $halfStar) {
                        echo '<i class="fas fa-star-half-alt"></i>';
                    } else {
                        echo '<i class="far fa-star"></i>';
                    }
                }
                ?>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-value"><?php echo number_format($totalReviews); ?></div>
            <div class="stat-label">total reviews</div>
        </div>
    </div>

    <?php
    // Display message if any
    if (!empty($message)) {
        echo '<div class="message ' . $messageType . '">' . $message . '</div>';
    }
    ?>

    <?php if(!$isLoggedIn): ?>
        <!-- Login Prompt for non-logged in users -->
        <div class="login-prompt">
            <p style="font-size:1.5rem; margin-bottom:1rem;">✨ want to share your experience?</p>
            <p style="margin-bottom:1rem;">Please <a href="login.php">login</a> or <a href="register.php">register</a> to rate us</p>
        </div>
    <?php endif; ?>

    <!-- Rating Form -->
    <div class="rate-box">
        <p style="font-size:1.8rem; margin-bottom:1rem;">how was your meal?</p>
        
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="rating-form">
            <input type="hidden" name="rating" id="ratingValue" value="<?php echo $userRating ?: 0; ?>">
            
            <div class="stars">
                <i class="<?php echo $userRating >= 1 ? 'fa-solid' : 'fa-regular'; ?> fa-star" data-rating="1"></i>
                <i class="<?php echo $userRating >= 2 ? 'fa-solid' : 'fa-regular'; ?> fa-star" data-rating="2"></i>
                <i class="<?php echo $userRating >= 3 ? 'fa-solid' : 'fa-regular'; ?> fa-star" data-rating="3"></i>
                <i class="<?php echo $userRating >= 4 ? 'fa-solid' : 'fa-regular'; ?> fa-star" data-rating="4"></i>
                <i class="<?php echo $userRating >= 5 ? 'fa-solid' : 'fa-regular'; ?> fa-star" data-rating="5"></i>
            </div>
            
            <div class="rating-value" id="ratingDisplay">
                <?php 
                if($userRating > 0) {
                    echo $userRating . ' star' . ($userRating > 1 ? 's' : '') . ' (your rating)';
                } else {
                    echo 'select rating';
                }
                ?>
            </div>
            
            <textarea name="review" rows="4" placeholder="tell us about your experience (optional)..."><?php echo htmlspecialchars($userReview); ?></textarea>
            
            <button type="submit" name="submit_rating" class="rate-btn" id="submitRating" <?php echo !$isLoggedIn ? 'disabled' : ($userRating == 0 ? 'disabled' : ''); ?>>
                <?php echo $userRating > 0 ? 'update rating' : 'submit rating'; ?>
            </button>
        </form>
    </div>

    <!-- Recent Reviews Section -->
    <?php if(mysqli_num_rows($reviews_result) > 0): ?>
    <div class="reviews-section">
        <h2>📝 recent reviews</h2>
        
        <div class="reviews-grid">
            <?php while($review = mysqli_fetch_assoc($reviews_result)): ?>
            <div class="review-card">
                <div class="review-header">
                    <span class="reviewer-name">
                        <i class="fas fa-user"></i> 
                        <?php echo htmlspecialchars($review['full_name'] ?: $review['username']); ?>
                    </span>
                    <span class="review-stars">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <i class="<?php echo $i <= $review['rating'] ? 'fas' : 'far'; ?> fa-star"></i>
                        <?php endfor; ?>
                    </span>
                </div>
                <?php if(!empty($review['review'])): ?>
                <p class="review-text">"<?php echo htmlspecialchars($review['review']); ?>"</p>
                <?php endif; ?>
                <div class="review-date">
                    <?php echo date('F j, Y', strtotime($review['created_at'])); ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="footer-note"><i class="fa-regular fa-star" style="color:#ff8800;"></i> we value your feedback</div>
</div>

<script>
(function() {
    const stars = document.querySelectorAll('.stars i');
    const ratingInput = document.getElementById('ratingValue');
    const ratingDisplay = document.getElementById('ratingDisplay');
    const submitBtn = document.getElementById('submitRating');
    let currentRating = <?php echo $userRating ?: 0; ?>;
    
    // Function to update star display
    function updateStars(rating) {
        stars.forEach((star, index) => {
            if (index < rating) {
                star.classList.remove('fa-regular');
                star.classList.add('fa-solid');
            } else {
                star.classList.remove('fa-solid');
                star.classList.add('fa-regular');
            }
        });
        
        // Update rating display text
        if (rating === 0) {
            ratingDisplay.textContent = 'select rating';
        } else {
            ratingDisplay.textContent = rating + ' star' + (rating > 1 ? 's' : '');
        }
        
        // Enable/disable submit button
        submitBtn.disabled = rating === 0;
    }
    
    // Add click handlers to stars
    stars.forEach(star => {
        star.addEventListener('click', function() {
            <?php if($isLoggedIn): ?>
            const rating = parseInt(this.getAttribute('data-rating'));
            currentRating = rating;
            ratingInput.value = rating;
            updateStars(rating);
            <?php endif; ?>
        });
        
        // Optional: hover effects
        star.addEventListener('mouseenter', function() {
            <?php if($isLoggedIn): ?>
            const hoverRating = parseInt(this.getAttribute('data-rating'));
            stars.forEach((s, index) => {
                if (index < hoverRating) {
                    s.classList.remove('fa-regular');
                    s.classList.add('fa-solid');
                } else {
                    if (index >= currentRating) {
                        s.classList.remove('fa-solid');
                        s.classList.add('fa-regular');
                    }
                }
            });
            <?php endif; ?>
        });
        
        star.addEventListener('mouseleave', function() {
            <?php if($isLoggedIn): ?>
            updateStars(currentRating);
            <?php endif; ?>
        });
    });
    
    // Initialize stars based on current rating
    if (currentRating > 0) {
        updateStars(currentRating);
    }
})();
</script>
</body>
</html>