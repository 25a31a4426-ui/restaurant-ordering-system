<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking | flavor forge</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',Roboto,sans-serif; }
        body { background:#0a0a0a; color:#f2f2f2; padding:20px; display:flex; justify-content:center; }
        .page { max-width:1300px; width:100%; background:#111; border-radius:2rem 2rem 1rem 1rem; box-shadow:0 20px 40px rgba(0,0,0,0.8), 0 0 0 1px #f80 inset; padding:2rem; }
        h1 { color:#ff8800; font-size:3rem; text-shadow:0 0 8px #ff8800aa; border-left:6px solid #ff8800; padding-left:1.5rem; }
        .top-nav { background:#000; padding:1rem 2rem; border-radius:60px; display:flex; flex-wrap:wrap; justify-content:center; gap:1.8rem; margin-bottom:2.5rem; border:1px solid #ff8800; box-shadow:0 5px 0 #ff8800; }
        .top-nav a { color:white; text-decoration:none; font-weight:600; font-size:1.2rem; padding:0.4rem 1rem; border-radius:40px; background:#1a1a1a; transition:0.2s; }
        .top-nav a:hover { background:#ff8800; color:black; transform:scale(1.05); }
        .booking-box { background:#1a1a1a; border-radius:2.5rem; padding:2.5rem; border:2px solid #ff8800; max-width:700px; margin:0 auto; }
        .booking-grid { display:grid; gap:1.8rem; }
        .booking-grid input, .booking-grid select, .booking-grid button { padding:1.2rem; background:#000; border:2px solid #ff8800; border-radius:3rem; color:white; font-size:1.2rem; width:100%; }
        .booking-grid input::placeholder { color:#aaa; }
        .booking-grid select option { background:#000; color:white; }
        .booking-grid button { background:#ff8800; color:black; font-weight:bold; font-size:1.5rem; cursor:pointer; transition:0.2s; border:none; }
        .booking-grid button:hover { background:white; }
        .footer-note { text-align:center; margin-top:3rem; color:#aaa; }
        #bookingMessage { color:#ff8800; margin-top:1rem; text-align:center; font-size:1.2rem; }
        .booking-grid input:focus, .booking-grid select:focus { outline: none; border-color: white; }
    </style>
</head>
<body>
<div class="page">
    <nav class="top-nav">
        <a href="homepage.html">Home</a>
        <a href="aboutus.php">About</a>  <!-- Updated to PHP version -->
        <a href="menu.php">Menu</a>      <!-- Updated to PHP version -->
        <a href="booking.php">Booking</a> <!-- Updated to PHP version (current page) -->
        <a href="rateus.html">Rate us</a>
        <a href="contacti.html">Contact</a>
    </nav>

    <h1>📅 reserve a table</h1>
    
    <?php
    // Initialize message variable
    $message = '';
    
    // Check if form was submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get and sanitize form data
        $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8') : '';
        $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8') : '';
        $date = isset($_POST['date']) ? htmlspecialchars(trim($_POST['date']), ENT_QUOTES, 'UTF-8') : '';
        $guests = isset($_POST['guests']) ? htmlspecialchars(trim($_POST['guests']), ENT_QUOTES, 'UTF-8') : '';
        
        // Basic validation
        if (empty($name) || empty($email) || empty($date) || empty($guests)) {
            $message = '<p style="color:#ff8800; text-align:center;">⚠️ Please fill in all fields</p>';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = '<p style="color:#ff8800; text-align:center;">⚠️ Please enter a valid email address</p>';
        } else {
            // In a real application, you would save this to a database here
            // For now, just show a success message
            $message = '<p style="color:#ff8800; text-align:center;">✅ Booking confirmed! See you on ' . $date . '</p>';
        }
    }
    ?>

    <div class="booking-box">
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <div class="booking-grid">
                <input type="text" name="name" placeholder="your name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                <input type="email" name="email" placeholder="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                <input type="date" name="date" placeholder="select date" value="<?php echo isset($_POST['date']) ? htmlspecialchars($_POST['date'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                <select name="guests">
                    <option value="2 guests" <?php echo (isset($_POST['guests']) && $_POST['guests'] == '2 guests') ? 'selected' : ''; ?>>2 guests</option>
                    <option value="4 guests" <?php echo (isset($_POST['guests']) && $_POST['guests'] == '4 guests') ? 'selected' : ''; ?>>4 guests</option>
                    <option value="6 guests" <?php echo (isset($_POST['guests']) && $_POST['guests'] == '6 guests') ? 'selected' : ''; ?>>6 guests</option>
                    <option value="8+ guests" <?php echo (isset($_POST['guests']) && $_POST['guests'] == '8+ guests') ? 'selected' : ''; ?>>8+ guests</option>
                </select>
                <button type="submit">BOOK NOW</button>
            </div>
        </form>
        <?php echo $message; ?>
    </div>
    
    <div class="footer-note"><i class="fas fa-calendar-check" style="color:#ff8800;"></i> secure your spot</div>
</div>

<?php
// Note: For a real application, you would typically:
// 1. Create a database table for bookings
// 2. Insert the form data into the database
// 3. Send confirmation emails
// 4. Check for double bookings
// This example provides the basic PHP form handling structure
?>

</body>
</html>