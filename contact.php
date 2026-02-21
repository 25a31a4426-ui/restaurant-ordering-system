<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | flavor forge</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',Roboto,sans-serif; }
        body { background:#0a0a0a; color:#f2f2f2; padding:20px; display:flex; justify-content:center; }
        .page { max-width:1300px; width:100%; background:#111; border-radius:2rem 2rem 1rem 1rem; box-shadow:0 20px 40px rgba(0,0,0,0.8), 0 0 0 1px #f80 inset; padding:2rem; }
        h1 { color:#ff8800; font-size:3rem; text-shadow:0 0 8px #ff8800aa; border-left:6px solid #ff8800; padding-left:1.5rem; }
        h3 { color:#ff8800; font-size:1.5rem; margin-bottom:0.75rem; }
        .top-nav { background:#000; padding:1rem 2rem; border-radius:60px; display:flex; flex-wrap:wrap; justify-content:center; gap:1.8rem; margin-bottom:2.5rem; border:1px solid #ff8800; box-shadow:0 5px 0 #ff8800; }
        .top-nav a { color:white; text-decoration:none; font-weight:600; font-size:1.2rem; padding:0.4rem 1rem; border-radius:40px; background:#1a1a1a; transition:0.2s; }
        .top-nav a:hover { background:#ff8800; color:black; transform:scale(1.05); }
        .contact-flex { display:flex; flex-wrap:wrap; gap:3rem; background:#151515; border-radius:2rem; padding:2rem; margin-top:1.5rem; }
        .info-col { flex:1; min-width:200px; }
        .info-col p { margin-bottom:1.2rem; font-size:1.1rem; }
        .form-col { flex:2; }
        .form-col input, .form-col textarea { width:100%; background:#000; border:2px solid #ff8800; border-radius:1.5rem; padding:1rem; color:white; font-size:1rem; margin-bottom:1rem; }
        .form-col input::placeholder, .form-col textarea::placeholder { color:#aaa; }
        .form-col button { background:#ff8800; color:black; border:none; border-radius:3rem; padding:1rem 2.5rem; font-weight:bold; font-size:1.2rem; cursor:pointer; transition:0.2s; }
        .form-col button:hover { background:white; }
        .footer-note { text-align:center; margin-top:3rem; color:#aaa; }
        #contactMessage { color:#ff8800; margin-top:1rem; text-align:center; font-size:1.2rem; }
        .form-col input:focus, .form-col textarea:focus { outline: none; border-color: white; }
    </style>
</head>
<body>
<div class="page">
    <nav class="top-nav">
        <a href="homepage.html">Home</a>
        <a href="aboutus.php">About</a>      <!-- Updated to PHP version -->
        <a href="menu.php">Menu</a>          <!-- Updated to PHP version -->
        <a href="booking.php">Booking</a>    <!-- Updated to PHP version -->
        <a href="rateus.html">Rate us</a>
        <a href="contact.php">Contact</a>    <!-- Updated to PHP version (current page) -->
    </nav>

    <h1>📞 contact us</h1>
    
    <?php
    // Initialize message variable
    $message = '';
    
    // Check if form was submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get and sanitize form data
        $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name']), ENT_QUOTES, 'UTF-8') : '';
        $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8') : '';
        $messageText = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message']), ENT_QUOTES, 'UTF-8') : '';
        
        // Basic validation
        if (empty($name) || empty($email) || empty($messageText)) {
            $message = '<p style="color:#ff8800; text-align:center;">⚠️ Please fill in all fields</p>';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = '<p style="color:#ff8800; text-align:center;">⚠️ Please enter a valid email address</p>';
        } else {
            // In a real application, you would send an email or save to database here
            // For demonstration, we'll show a success message
            
            // Optional: You could send an email using PHP's mail() function
            // $to = "hello@flavorforge.com";
            // $subject = "New contact form message from $name";
            // $body = "Name: $name\nEmail: $email\n\nMessage:\n$messageText";
            // mail($to, $subject, $body);
            
            $message = '<p style="color:#ff8800; text-align:center;">✅ Thank you for your message! We\'ll get back to you soon.</p>';
        }
    }
    ?>

    <div class="contact-flex">
        <div class="info-col">
            <?php
            // PHP array for contact information (easily editable)
            $contactInfo = [
                'address' => [
                    'icon' => 'fas fa-map-pin',
                    'title' => 'address',
                    'content' => '42 black orange street,<br> foodie district, NY 10001'
                ],
                'email' => [
                    'icon' => 'fas fa-envelope',
                    'title' => 'email',
                    'content' => 'hello@flavorforge.com'
                ],
                'phone' => [
                    'icon' => 'fas fa-phone-alt',
                    'title' => 'phone',
                    'content' => '+1 (212) 555 0842'
                ]
            ];

            foreach ($contactInfo as $item) {
                echo '<h3><i class="' . $item['icon'] . '" style="margin-right:10px;"></i> ' . $item['title'] . '</h3>' . "\n";
                echo '<p>' . $item['content'] . '</p>' . "\n";
            }
            ?>
        </div>
        <div class="form-col">
            <h3>send a message</h3>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <input type="text" name="name" placeholder="your name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                <input type="email" name="email" placeholder="your email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                <textarea name="message" rows="5" placeholder="your message..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                <button type="submit">send message</button>
            </form>
            <?php echo $message; ?>
        </div>
    </div>
    <div class="footer-note"><i class="fas fa-phone"></i> talk to us · we listen</div>
</div>

<?php
// Note: For a real application, you would typically:
// 1. Add email functionality to send the message to the restaurant
// 2. Store messages in a database for reference
// 3. Add CAPTCHA to prevent spam
// 4. Implement rate limiting
// This example provides the basic PHP form handling structure
?>

</body>
</html>