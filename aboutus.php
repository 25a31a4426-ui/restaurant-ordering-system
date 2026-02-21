<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About us | flavor forge</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',Roboto,sans-serif; }
        body { background:#0a0a0a; color:#f2f2f2; padding:20px; display:flex; justify-content:center; }
        .page { max-width:1300px; width:100%; background:#111; border-radius:2rem 2rem 1rem 1rem; box-shadow:0 20px 40px rgba(0,0,0,0.8), 0 0 0 1px #f80 inset; padding:2rem; }
        h1 { color:#ff8800; font-size:3rem; text-shadow:0 0 8px #ff8800aa; border-left:6px solid #ff8800; padding-left:1.5rem; }
        h2 { color:white; font-size:2rem; margin:2rem 0 1.5rem; border-bottom:3px solid #ff8800; padding-bottom:0.3rem; display:inline-block; }
        .top-nav { background:#000; padding:1rem 2rem; border-radius:60px; display:flex; flex-wrap:wrap; justify-content:center; gap:1.8rem; margin-bottom:2.5rem; border:1px solid #ff8800; box-shadow:0 5px 0 #ff8800; }
        .top-nav a { color:white; text-decoration:none; font-weight:600; font-size:1.2rem; padding:0.4rem 1rem; border-radius:40px; background:#1a1a1a; transition:0.2s; }
        .top-nav a:hover { background:#ff8800; color:black; transform:scale(1.05); }
        .ambience-detail { background:#1e1e1e; border-left:6px solid #ff8800; padding:1.8rem; border-radius:2rem; margin:1.8rem 0; font-size:1.2rem; }
        .founder-grid { display:flex; gap:3rem; justify-content:center; flex-wrap:wrap; margin-top:2rem; }
        .person-card { background:#121212; padding:1.5rem; border-radius:2rem; width:280px; text-align:center; border:1px solid #ff8800; }
        .person-card i { font-size:4rem; color:#ff8800; background:black; padding:1rem; border-radius:50%; border:2px solid white; }
        .footer-note { text-align:center; margin-top:3rem; color:#aaa; }
        .ambience-img { display:flex; gap:1rem; flex-wrap:wrap; margin-top:1rem; }
        .ambience-img img { border-radius:2rem; border:3px solid #ff8800; width:200px; height:130px; object-fit:cover; }
    </style>
</head>
<body>
<div class="page">
    <nav class="top-nav">
        <a href="homepage.html">Home</a>
        <a href="aboutus.php">About</a>  <!-- Changed to aboutus.php -->
        <a href="menu.php">Menu</a>      <!-- Changed to menu.php -->
        <a href="booking.html">Booking</a>
        <a href="rateus.html">Rate us</a>
        <a href="contacti.html">Contact</a>
    </nav>

    <h1>🏮 about flavor forge</h1>

    <!-- ambience of restaurant -->
    <h2>ambience · raw & warm</h2>
    <div class="ambience-detail">
        <i class="fas fa-fire" style="color:#ff8800; font-size:2rem; margin-right:1rem;"></i>
        <?php
        // PHP variable for ambience description (easily editable)
        $ambienceText = "Exposed brick, dim orange pendant lights, and live acoustic music. Our dining room blends industrial black steel with warm wooden touches — intimate booths and an open kitchen where flames dance. The aroma of charcoal and spices fills the air.";
        echo $ambienceText;
        ?>
    </div>
    <div class="ambience-img">
        <?php
        // Array of ambience images (easily extendable)
        $ambienceImages = [
            [
                'src' => 'https://images.pexels.com/photos/260922/pexels-photo-260922.jpeg?auto=compress&cs=tinysrgb&w=300',
                'alt' => 'restaurant interior'
            ],
            [
                'src' => 'https://images.pexels.com/photos/827513/pexels-photo-827513.jpeg?auto=compress&cs=tinysrgb&w=300',
                'alt' => 'dining area'
            ]
        ];

        foreach ($ambienceImages as $image) {
            $safeSrc = htmlspecialchars($image['src'], ENT_QUOTES, 'UTF-8');
            $safeAlt = htmlspecialchars($image['alt'], ENT_QUOTES, 'UTF-8');
            echo '<img src="' . $safeSrc . '" alt="' . $safeAlt . '">' . "\n";
        }
        ?>
    </div>

    <!-- founder & chef details -->
    <h2 style="margin-top:3rem;">founder & executive chef</h2>
    <div class="founder-grid">
        <?php
        // PHP array for team members
        $teamMembers = [
            [
                'icon' => 'fas fa-user-tie',
                'name' => 'maya rodriguez',
                'role' => 'founder · vision',
                'description' => 'Former food anthropologist, obsessed with smoke & spice. Opened Flavor Forge in 2016 to merge rustic techniques with urban energy.'
            ],
            [
                'icon' => 'fas fa-hat-chef',
                'name' => 'liam choi',
                'role' => 'executive chef',
                'description' => '15 years in Michelin kitchens. Master of live-fire cooking and Korean‑inspired BBQ. He crafts every special with citrus & heat.'
            ]
        ];

        foreach ($teamMembers as $member) {
            $safeIcon = htmlspecialchars($member['icon'], ENT_QUOTES, 'UTF-8');
            $safeName = htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8');
            $safeRole = htmlspecialchars($member['role'], ENT_QUOTES, 'UTF-8');
            $safeDesc = htmlspecialchars($member['description'], ENT_QUOTES, 'UTF-8');
            
            echo '<div class="person-card">' . "\n";
            echo '    <i class="' . $safeIcon . '"></i>' . "\n";
            echo '    <h3 style="color:#ff8800;">' . $safeName . '</h3>' . "\n";
            echo '    <p style="color:#ff8800;">' . $safeRole . '</p>' . "\n";
            echo '    <p>' . $safeDesc . '</p>' . "\n";
            echo '</div>' . "\n";
        }
        ?>
    </div>
    <div class="footer-note"><i class="fas fa-leaf" style="color:#ff8800;"></i> about · forged in passion</div>
</div>
</body>
</html>