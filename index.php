<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'] ?? 'User';

// Handle logout
if (isset($_GET['logout'])) {
    // Clear all session variables
    $_SESSION = array();
    
    // Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
    
    // Redirect to login page
    header("Location: login.php?logout=success");
    exit();
}

// Initialize jokes count if not set
if (!isset($_SESSION['jokes_loaded'])) {
    $_SESSION['jokes_loaded'] = 0;
}

// Fetch initial joke via PHP for better performance
$initialJoke = null;
if (!isset($_SESSION['initial_joke_loaded'])) {
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => 'https://v2.jokeapi.dev/joke/Any?safe-mode',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 5,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false
    ]);
    
    $response = curl_exec($ch);
    if (!curl_errno($ch)) {
        $initialJoke = json_decode($response, true);
        $_SESSION['jokes_loaded']++;
    }
    curl_close($ch);
    $_SESSION['initial_joke_loaded'] = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blissful Brews ☕ - Artisan Coffee & Smiles</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Blissful Brews ☕</div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#jokes">Daily Jokes</a></li>
                <li><a href="#menu">Menu</a></li>
                <li><a href="#order">Order Now</a></li>
                <li><a href="#gallery">Gallery</a></li>
                <li><a href="#reviews">Reviews</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="#profile" class="nav-user">👋 <?php echo htmlspecialchars($username); ?></a></li>
                <li><a href="?logout=true" class="nav-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <!-- Profile Section -->
    <section id="profile" class="profile-section">
        <div class="profile-container">
            <div class="profile-card">
                <h2 class="section-title">Welcome, <?php echo htmlspecialchars($username); ?>! 🌸</h2>
                <p class="section-subtitle">Your Blissful Brews Dashboard</p>
                
                <div class="profile-content">
                    <div class="profile-welcome">
                        <div class="welcome-icon">☕💖</div>
                        <h3>So glad to see you again!</h3>
                        <p>We've missed your wonderful energy in our café!</p>
                    </div>
                    
                    <div class="profile-features">
                        <div class="feature-card">
                            <div class="feature-icon">🎯</div>
                            <h4>Exclusive Offers</h4>
                            <p>Special discounts just for you!</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-icon">📱</div>
                            <h4>Quick Order</h4>
                            <p>Faster ordering experience</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-icon">💝</div>
                            <h4>Rewards</h4>
                            <p>Earn points with every order</p>
                        </div>
                    </div>
                    
                    <div class="profile-actions">
                        <a href="#order" class="btn btn-primary">Order Now 🛍️</a>
                        <a href="#jokes" class="btn btn-secondary">Get a Joke 😄</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="home" class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Welcome to Blissful Brews</h1>
            <p class="hero-subtitle">Where every cup tells a story & laughter fills the air ✨</p>
            <div class="hero-buttons">
                <a href="#order" class="btn btn-primary">Order Now</a>
                <a href="#jokes" class="btn btn-secondary">Get Your Daily Laugh</a>
            </div>
        </div>
        <div class="floating-hearts">
            <span class="heart">💖</span>
            <span class="heart">☕</span>
            <span class="heart">🌸</span>
            <span class="heart">💕</span>
            <span class="heart">🧁</span>
        </div>
    </section>

    <section id="jokes" class="joke-section featured">
        <div class="api-badge">
            <span class="badge-icon">🔌</span>
            <span class="badge-text">PHP-Powered Joke API</span>
        </div>
        <h2 class="section-title">Your Daily Dose of Laughter! 😄</h2>
        <p class="section-subtitle">Fresh jokes served via secure PHP backend - Because happiness is our secret ingredient!</p>
        
        <div class="joke-container">
            <div class="joke-card featured-card">
                <div class="joke-header">
                    <div class="joke-icon">🎭</div>
                    <div class="api-info">
                        <p class="api-status"><span class="status-dot"></span> PHP Backend Active</p>
                        <p class="api-note">Secure API calls via PHP</p>
                    </div>
                </div>
                <div id="joke-display" class="joke-text">
                    <?php
                    if ($initialJoke && isset($initialJoke['type'])) {
                        if ($initialJoke['type'] === 'single') {
                            echo htmlspecialchars($initialJoke['joke']);
                        } else {
                            echo '<strong>' . htmlspecialchars($initialJoke['setup']) . '</strong><br><br><em>' . htmlspecialchars($initialJoke['delivery']) . '</em>';
                        }
                    } else {
                        echo 'Loading your first joke...';
                    }
                    ?>
                </div>
                <div class="joke-actions">
                    <button id="joke-btn" class="btn btn-joke">
                        ✨ Get Another Joke ✨
                    </button>
                    <button id="auto-joke-btn" class="btn btn-auto-joke">
                        🔄 Auto-Refresh: <span id="auto-status">OFF</span>
                    </button>
                </div>
                <div id="joke-loader" class="loader" style="display: none;">
                    <div class="coffee-cup">☕</div>
                    <p>Fetching fresh joke via PHP API...</p>
                </div>
                <div class="joke-stats">
                    <div class="stat-item">
                        <span class="stat-number" id="joke-count"><?php echo $_SESSION['jokes_loaded']; ?></span>
                        <span class="stat-label">Jokes Loaded</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">∞</span>
                        <span class="stat-label">Available</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number" id="last-update">Just now</span>
                        <span class="stat-label">Last Updated</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="offers" class="offers-section">
        <h2 class="section-title">Special Offers 🎉</h2>
        <div class="offers-grid">
            <div class="offer-card">
                <div class="offer-badge">New!</div>
                <h3>Happy Hour</h3>
                <p class="offer-time">2pm - 5pm Daily</p>
                <p>All coffee drinks</p>
                <div class="offer-discount">30% OFF</div>
            </div>
            <div class="offer-card">
                <div class="offer-badge">Popular</div>
                <h3>Loyalty Card</h3>
                <p class="offer-time">Every Visit</p>
                <p>Buy 5 Get 1 Free</p>
                <div class="offer-discount">FREE Coffee</div>
            </div>
            <div class="offer-card">
                <div class="offer-badge">Weekend</div>
                <h3>Brunch Special</h3>
                <p class="offer-time">Sat & Sun 9am-12pm</p>
                <p>Coffee + Pastry Combo</p>
                <div class="offer-discount">$8.99</div>
            </div>
        </div>
    </section>

    <section id="menu" class="menu-section">
        <h2 class="section-title">Our Delightful Menu</h2>
        <p class="section-subtitle">Handcrafted with love & the finest ingredients</p>
        
        <div class="menu-category">
            <h3 class="category-title">☕ Signature Coffees</h3>
            <div class="menu-grid">
                <div class="menu-card">
                    <div class="card-emoji">☕</div>
                    <h4>Vanilla Dream Latte</h4>
                    <p>Silky espresso with vanilla bean & steamed milk</p>
                    <span class="price">$5.50</span>
                </div>
                <div class="menu-card">
                    <div class="card-emoji">🌸</div>
                    <h4>Rose Gold Cappuccino</h4>
                    <p>Delicate rose-infused cappuccino topped with gold dust</p>
                    <span class="price">$6.00</span>
                </div>
                <div class="menu-card">
                    <div class="card-emoji">🍓</div>
                    <h4>Strawberry Cloud Macchiato</h4>
                    <p>Sweet strawberry syrup with fluffy milk foam</p>
                    <span class="price">$5.75</span>
                </div>
                <div class="menu-card">
                    <div class="card-emoji">🍯</div>
                    <h4>Honey Lavender Latte</h4>
                    <p>Aromatic lavender & sweet honey in perfect harmony</p>
                    <span class="price">$5.50</span>
                </div>
                <div class="menu-card">
                    <div class="card-emoji">🍫</div>
                    <h4>Mocha Paradise</h4>
                    <p>Rich chocolate meets bold espresso</p>
                    <span class="price">$5.25</span>
                </div>
                <div class="menu-card">
                    <div class="card-emoji">🌈</div>
                    <h4>Unicorn Frappuccino</h4>
                    <p>Magical blend of berry & vanilla with rainbow sprinkles</p>
                    <span class="price">$6.50</span>
                </div>
            </div>
        </div>

        <div class="menu-category">
            <h3 class="category-title">🧁 Sweet Treats</h3>
            <div class="menu-grid">
                <div class="menu-card">
                    <div class="card-emoji">🧁</div>
                    <h4>Pink Velvet Cupcake</h4>
                    <p>Moist pink velvet with cream cheese frosting</p>
                    <span class="price">$4.50</span>
                </div>
                <div class="menu-card">
                    <div class="card-emoji">🍰</div>
                    <h4>Lavender Cheesecake</h4>
                    <p>Creamy cheesecake with lavender honey drizzle</p>
                    <span class="price">$5.00</span>
                </div>
                <div class="menu-card">
                    <div class="card-emoji">🥐</div>
                    <h4>Butter Croissant</h4>
                    <p>Flaky, buttery perfection fresh from the oven</p>
                    <span class="price">$3.50</span>
                </div>
                <div class="menu-card">
                    <div class="card-emoji">🍪</div>
                    <h4>Raspberry Macaron</h4>
                    <p>Delicate French macaron with raspberry filling</p>
                    <span class="price">$3.00</span>
                </div>
            </div>
        </div>
    </section>

    <section id="order" class="order-section">
        <h2 class="section-title">Order Your Favorites 💖</h2>
        <p class="section-subtitle">Quick & easy ordering - ready in 15 minutes!</p>
        
        <div class="order-container">
            <form id="order-form" class="order-form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" name="name" required placeholder="Enter your name">
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" required placeholder="(555) 123-4567">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Select Your Drink</label>
                    <select name="drink" required>
                        <option value="">Choose a drink...</option>
                        <option value="Vanilla Dream Latte - $5.50">Vanilla Dream Latte - $5.50</option>
                        <option value="Rose Gold Cappuccino - $6.00">Rose Gold Cappuccino - $6.00</option>
                        <option value="Strawberry Cloud Macchiato - $5.75">Strawberry Cloud Macchiato - $5.75</option>
                        <option value="Honey Lavender Latte - $5.50">Honey Lavender Latte - $5.50</option>
                        <option value="Mocha Paradise - $5.25">Mocha Paradise - $5.25</option>
                        <option value="Unicorn Frappuccino - $6.50">Unicorn Frappuccino - $6.50</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Add a Treat? (Optional)</label>
                    <select name="treat">
                        <option value="">No, thank you</option>
                        <option value="Pink Velvet Cupcake - $4.50">Pink Velvet Cupcake - $4.50</option>
                        <option value="Lavender Cheesecake - $5.00">Lavender Cheesecake - $5.00</option>
                        <option value="Butter Croissant - $3.50">Butter Croissant - $3.50</option>
                        <option value="Raspberry Macaron - $3.00">Raspberry Macaron - $3.00</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Special Instructions</label>
                    <textarea name="notes" rows="3" placeholder="Any special requests? Extra foam, less sugar, etc."></textarea>
                </div>

                <button type="submit" class="btn btn-order">
                    🛍️ Place Order
                </button>
                <div id="order-confirmation" class="order-confirmation" style="display: none;"></div>
            </form>
        </div>
    </section>

    <section id="gallery" class="gallery-section">
        <h2 class="section-title">Our Cozy Space 📸</h2>
        <p class="section-subtitle">Step into our beautiful café</p>
        
        <div class="gallery-grid">
            <div class="gallery-item">
                <div class="gallery-placeholder" style="background: linear-gradient(135deg, #FFE4E1, #FFC0CB);">
                    <span class="gallery-icon">☕</span>
                    <p>Artisan Latte Art</p>
                </div>
            </div>
            <div class="gallery-item">
                <div class="gallery-placeholder" style="background: linear-gradient(135deg, #E6E6FA, #D8BFD8);">
                    <span class="gallery-icon">🌸</span>
                    <p>Floral Decor</p>
                </div>
            </div>
            <div class="gallery-item">
                <div class="gallery-placeholder" style="background: linear-gradient(135deg, #FFDAB9, #FFE4B5);">
                    <span class="gallery-icon">🧁</span>
                    <p>Fresh Pastries</p>
                </div>
            </div>
            <div class="gallery-item">
                <div class="gallery-placeholder" style="background: linear-gradient(135deg, #F0FFF0, #E0FFE0);">
                    <span class="gallery-icon">🪴</span>
                    <p>Cozy Corner</p>
                </div>
            </div>
            <div class="gallery-item">
                <div class="gallery-placeholder" style="background: linear-gradient(135deg, #FFB6C1, #FFA0B4);">
                    <span class="gallery-icon">💕</span>
                    <p>Comfy Seating</p>
                </div>
            </div>
            <div class="gallery-item">
                <div class="gallery-placeholder" style="background: linear-gradient(135deg, #DDA0DD, #DA70D6);">
                    <span class="gallery-icon">✨</span>
                    <p>Aesthetic Vibes</p>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="reviews-section">
        <h2 class="section-title">What Our Customers Say 💬</h2>
        <p class="section-subtitle">Real reviews from real coffee lovers!</p>
        
        <div class="reviews-grid">
            <div class="review-card">
                <div class="stars">⭐⭐⭐⭐⭐</div>
                <p class="review-text">"The Rose Gold Cappuccino is absolutely divine! And the joke corner always makes my day. Such a unique and fun café!"</p>
                <div class="reviewer">
                    <div class="reviewer-avatar">S</div>
                    <div class="reviewer-info">
                        <p class="reviewer-name">Sarah M.</p>
                        <p class="reviewer-date">2 days ago</p>
                    </div>
                </div>
            </div>

            <div class="review-card">
                <div class="stars">⭐⭐⭐⭐⭐</div>
                <p class="review-text">"Best coffee in town! The atmosphere is so girly and cute. I bring all my friends here. The jokes API feature is genius!"</p>
                <div class="reviewer">
                    <div class="reviewer-avatar">E</div>
                    <div class="reviewer-info">
                        <p class="reviewer-name">Emily R.</p>
                        <p class="reviewer-date">1 week ago</p>
                    </div>
                </div>
            </div>

            <div class="review-card">
                <div class="stars">⭐⭐⭐⭐⭐</div>
                <p class="review-text">"I'm obsessed with their Unicorn Frappuccino! Plus, getting a random joke with my coffee order always brightens my morning. 10/10!"</p>
                <div class="reviewer">
                    <div class="reviewer-avatar">M</div>
                    <div class="reviewer-info">
                        <p class="reviewer-name">Madison K.</p>
                        <p class="reviewer-date">2 weeks ago</p>
                    </div>
                </div>
            </div>

            <div class="review-card">
                <div class="stars">⭐⭐⭐⭐⭐</div>
                <p class="review-text">"Perfect study spot! Great WiFi, amazing coffee, and when I need a break, the joke generator is perfect. Such attention to detail!"</p>
                <div class="reviewer">
                    <div class="reviewer-avatar">A</div>
                    <div class="reviewer-info">
                        <p class="reviewer-name">Ava L.</p>
                        <p class="reviewer-date">3 weeks ago</p>
                    </div>
                </div>
            </div>

            <div class="review-card">
                <div class="stars">⭐⭐⭐⭐⭐</div>
                <p class="review-text">"The lavender cheesecake paired with a Honey Lavender Latte is heaven! And I love that they have a live joke API - so creative!"</p>
                <div class="reviewer">
                    <div class="reviewer-avatar">O</div>
                    <div class="reviewer-info">
                        <p class="reviewer-name">Olivia T.</p>
                        <p class="reviewer-date">1 month ago</p>
                    </div>
                </div>
            </div>

            <div class="review-card">
                <div class="stars">⭐⭐⭐⭐⭐</div>
                <p class="review-text">"This place is Instagram gold! Beautiful aesthetics, delicious drinks, and the daily jokes keep everyone smiling. A must-visit!"</p>
                <div class="reviewer">
                    <div class="reviewer-avatar">C</div>
                    <div class="reviewer-info">
                        <p class="reviewer-name">Chloe W.</p>
                        <p class="reviewer-date">1 month ago</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about-section">
        <h2 class="section-title">About Blissful Brews</h2>
        <div class="about-content">
            <div class="about-text">
                <p>Welcome to Blissful Brews, where passion for coffee meets the joy of laughter! ☕💖</p>
                <p>Founded in 2024, our cozy café is more than just a place to grab your morning coffee. We believe that happiness comes in small moments - a perfectly crafted latte, a delicious pastry, and a good laugh with friends.</p>
                <p>Our baristas are artists who pour their hearts into every cup, using ethically sourced beans and the finest ingredients. And because we believe laughter is the best medicine, we've integrated a live JokeAPI to brighten your day with fresh jokes!</p>
                <p class="about-tagline">✨ Life's too short for bad coffee and serious faces ✨</p>
            </div>
        </div>
    </section>

    <section id="newsletter" class="newsletter-section">
        <h2 class="section-title">Stay Connected 💌</h2>
        <p class="section-subtitle">Get weekly specials & exclusive offers!</p>
        
        <div class="newsletter-container">
            <form id="newsletter-form" class="newsletter-form">
                <input type="email" name="email" required placeholder="Enter your email address">
                <button type="submit" class="btn btn-newsletter">Subscribe</button>
            </form>
            <div id="newsletter-confirmation" class="newsletter-confirmation" style="display: none;"></div>
            
            <div class="social-links">
                <p>Follow us on social media:</p>
                <div class="social-icons">
                    <a href="#" class="social-icon">📘 Facebook</a>
                    <a href="#" class="social-icon">📷 Instagram</a>
                    <a href="#" class="social-icon">🐦 Twitter</a>
                    <a href="#" class="social-icon">📌 Pinterest</a>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <h2 class="section-title">Visit Us</h2>
        <div class="contact-content">
            <div class="contact-card">
                <h3>📍 Location</h3>
                <p>Poblacion Uno</p>
                <p>Bansalan, Davao Del Sur</p>
            </div>
            <div class="contact-card">
                <h3>⏰ Hours</h3>
                <p>Monday - Friday: 7am - 8pm</p>
                <p>Saturday - Sunday: 8am - 9pm</p>
            </div>
            <div class="contact-card">
                <h3>📞 Contact</h3>
                <p>Phone: 09678752500</p>
                <p>Email: hello@blissfulbrews.com</p>
            </div>
        </div>
    </section>

    <footer>
        <p>Made with 💖 and ☕ by Blissful Brews | Jokes powered by <a href="https://jokeapi.dev" target="_blank" style="color: white; text-decoration: underline;">JokeAPI</a></p>
        <p>&copy; <?php echo date('Y'); ?> Blissful Brews. All rights reserved.</p>
        <p>Logged in as: <?php echo htmlspecialchars($username); ?> | <a href="?logout=true" style="color: white; text-decoration: underline;">Logout</a></p>
    </footer>

    <script src="script.js"></script>
</body>
</html>