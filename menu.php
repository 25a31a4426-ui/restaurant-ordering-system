<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu | flavor forge</title>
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
        .search-bar { display:flex; background:black; border:2px solid #ff8800; border-radius:50px; padding:0.3rem 0.3rem 0.3rem 1.8rem; max-width:450px; margin:1.5rem 0 2rem 0; }
        .search-bar input { flex:1; background:transparent; border:none; outline:none; color:white; font-size:1.2rem; }
        .search-bar button { background:#ff8800; border:none; border-radius:50px; padding:0.8rem 2rem; font-weight:bold; color:black; cursor:pointer; transition:0.2s; }
        .search-bar button:hover { background:white; }
        .card-grid { display:flex; flex-wrap:wrap; gap:2rem; justify-content:center; margin-top:2rem; }
        .card { background:#1c1c1c; border:1px solid #ff8800; border-radius:2rem; padding:1.5rem; width:280px; transition:0.2s; box-shadow:0 10px 0 #0f0f0f; }
        .card:hover { border-color:white; box-shadow:0 0 15px #ff8800; }
        .card img { width:100%; height:190px; object-fit:cover; border-radius:1.2rem; border:2px solid #ff8800; }
        .price-tag { color:#ff8800; font-weight:700; font-size:1.6rem; display:block; margin-top:0.5rem; }
        .footer-note { text-align:center; margin-top:3rem; color:#aaa; }
        #menuMessage { color:#ff8800; margin-top:1rem; text-align:center; }
    </style>
</head>
<body>
<div class="page">
    <nav class="top-nav">
        <a href="homepage.html">Home</a>
        <a href="aboutus.html">About</a>
        <a href="menu.php">Menu</a>  <!-- Changed to menu.php -->
        <a href="booking.html">Booking</a>
        <a href="rateus.html">Rate us</a>
        <a href="contacti.html">Contact</a>
    </nav>

    <h1>📜 fire menu</h1>

    <!-- search bar -->
    <div class="search-bar">
        <input type="text" placeholder="Search dishes (eg. steak, pasta...)" id="menuSearchInput">
        <button id="menuSearchBtn"><i class="fas fa-search"></i> search</button>
    </div>

    <!-- menu items grid -->
    <div class="card-grid" id="menuGrid">
        <?php
        // PHP array for menu items (easily extendable)
        $menuItems = [
            [
                'name' => 'orange glaze steak',
                'price' => '$34.90',
                'img' => 'https://images.pexels.com/photos/376464/pexels-photo-376464.jpeg?auto=compress&cs=tinysrgb&w=300',
                'alt' => 'steak'
            ],
            [
                'name' => 'smoked brisket burger',
                'price' => '$21.50',
                'img' => 'https://images.pexels.com/photos/1639557/pexels-photo-1639557.jpeg?auto=compress&cs=tinysrgb&w=300',
                'alt' => 'burger'
            ],
            [
                'name' => 'charred octopus',
                'price' => '$29.00',
                'img' => 'https://images.pexels.com/photos/3738747/pexels-photo-3738747.jpeg?auto=compress&cs=tinysrgb&w=300',
                'alt' => 'octopus'
            ],
            [
                'name' => 'black garlic pasta',
                'price' => '$18.90',
                'img' => 'https://images.pexels.com/photos/1437267/pexels-photo-1437267.jpeg?auto=compress&cs=tinysrgb&w=300',
                'alt' => 'pasta'
            ],
            [
                'name' => 'blood orange cheesecake',
                'price' => '$12.50',
                'img' => 'https://images.pexels.com/photos/1126353/pexels-photo-1126353.jpeg?auto=compress&cs=tinysrgb&w=300',
                'alt' => 'cheesecake'
            ]
        ];

        // Loop through items and output card HTML
        foreach ($menuItems as $item) {
            // Use htmlspecialchars to prevent XSS in case names ever include special chars
            $safeName = htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8');
            $safePrice = htmlspecialchars($item['price'], ENT_QUOTES, 'UTF-8');
            $safeImg = htmlspecialchars($item['img'], ENT_QUOTES, 'UTF-8');
            $safeAlt = htmlspecialchars($item['alt'], ENT_QUOTES, 'UTF-8');
            
            echo '<div class="card menu-item" data-name="' . strtolower($safeName) . '">' . "\n";
            echo '    <img src="' . $safeImg . '" alt="' . $safeAlt . '">' . "\n";
            echo '    <h3 style="color:#ff8800;">' . $safeName . '</h3>' . "\n";
            echo '    <span class="price-tag">' . $safePrice . '</span>' . "\n";
            echo '</div>' . "\n";
        }
        ?>
    </div>
    <p id="menuMessage"></p>

    <div class="footer-note"><i class="fas fa-magnifying-glass" style="color:#ff8800;"></i> search · find your flavor</div>
</div>

<script>
    (function() {
        const searchBtn = document.getElementById('menuSearchBtn');
        const searchInput = document.getElementById('menuSearchInput');
        const menuItems = document.querySelectorAll('.menu-item');
        const msg = document.getElementById('menuMessage');

        function filterMenu() {
            const term = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;
            menuItems.forEach(item => {
                const name = item.getAttribute('data-name') || '';
                if (name.includes(term) || term === '') {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            if (visibleCount === 0 && term !== '') {
                msg.innerText = '⛔ no matching dishes, but our kitchen is always open.';
            } else {
                msg.innerText = '';
            }
        }

        searchBtn.addEventListener('click', filterMenu);
        searchInput.addEventListener('keyup', (e) => { if (e.key === 'Enter') filterMenu(); });
    })();
</script>
</body>
</html>