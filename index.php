<?php
// Include database connection
require_once __DIR__ . '/config/database.php';

// Test if $pdo exists
if (!isset($pdo)) {
    die("Database connection error: \$pdo variable not set. Please check config/database.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>AUTOMOSCHITTO | Premium Auto Trading</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #ffffff; color: #1a2e1a; }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }
        
        /* Header & Navigation */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 24px 0; flex-wrap: wrap; gap: 20px; }
        .logo { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .logo-circle { width: 50px; height: 50px; background: linear-gradient(135deg, #2d6a4f, #1b4332); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; font-weight: 800; box-shadow: 0 10px 20px -5px rgba(45,106,79,0.3); }
        .logo-text { font-size: 24px; font-weight: 800; color: #1a2e1a; }
        .nav-links { display: flex; gap: 32px; align-items: center; }
        .nav-links a { text-decoration: none; color: #1a2e1a; font-weight: 500; transition: color 0.2s; }
        .nav-links a:hover { color: #2d6a4f; }
        
        /* Admin Button */
        .admin-btn {
            background: transparent;
            border: 1.5px solid #2d6a4f;
            color: #2d6a4f;
            padding: 8px 20px;
            border-radius: 40px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .admin-btn:hover {
            background: #2d6a4f;
            color: white;
            border-color: #2d6a4f;
        }
        .admin-btn i {
            font-size: 14px;
        }
        
        /* Hero Section */
        .hero { padding: 80px 0; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 32px; margin: 24px 0; text-align: center; }
        .hero h1 { font-size: 56px; font-weight: 800; background: linear-gradient(135deg, #2d6a4f, #d4a373); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 16px; }
        .hero p { font-size: 20px; color: #4a5b4a; margin-bottom: 40px; }
        .slogan { font-size: 24px; font-weight: 600; color: #2d6a4f; margin-bottom: 32px; }
        .cta-buttons { display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; }
        .btn-primary, .btn-secondary { padding: 14px 36px; border-radius: 60px; font-weight: 600; text-decoration: none; transition: all 0.3s; display: inline-block; }
        .btn-primary { background: linear-gradient(135deg, #2d6a4f, #1b4332); color: white; box-shadow: 0 4px 12px rgba(45,106,79,0.3); }
        .btn-secondary { background: transparent; border: 2px solid #2d6a4f; color: #2d6a4f; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(45,106,79,0.4); }
        .btn-secondary:hover { background: #2d6a4f; color: white; }
        
        .notice { background: #fff3e0; border-left: 4px solid #d4a373; padding: 20px; border-radius: 16px; margin: 40px 0; text-align: center; }
        .notice p { margin: 8px 0; color: #5a3e2a; }
        
        .featured-section { padding: 60px 0; }
        .section-title { font-size: 36px; font-weight: 700; margin-bottom: 40px; text-align: center; }
        .cars-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 32px; }
        .car-card { background: white; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: all 0.3s; border: 1px solid #e9ecef; }
        .car-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .car-card-img { height: 220px; background: #e9ecef; overflow: hidden; }
        .car-card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
        .car-card:hover .car-card-img img { transform: scale(1.05); }
        .car-card-info { padding: 24px; }
        .car-title { font-size: 22px; font-weight: 700; margin-bottom: 8px; }
        .car-details { display: flex; gap: 16px; color: #666; font-size: 14px; margin: 16px 0; flex-wrap: wrap; }
        .car-price { font-size: 28px; font-weight: 800; color: #2d6a4f; margin: 16px 0; }
        .btn-details { background: #1a2e1a; color: white; padding: 12px; border-radius: 40px; text-align: center; text-decoration: none; display: block; font-weight: 600; transition: background 0.2s; }
        .btn-details:hover { background: #2d6a4f; }
        
        footer { background: #1a2e1a; color: #e9ecef; padding: 60px 0 30px; margin-top: 60px; }
        .footer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; margin-bottom: 40px; }
        .footer-logo .logo-circle { width: 60px; height: 60px; font-size: 32px; }
        .contact-info i { width: 30px; color: #d4a373; }
        .map-container { border-radius: 16px; overflow: hidden; height: 200px; }
        iframe { width: 100%; height: 100%; border: 0; }
        .copyright { text-align: center; padding-top: 30px; border-top: 1px solid #2d4a2d; }
        
        @media (max-width: 768px) { 
            .navbar { flex-direction: column; }
            .hero h1 { font-size: 36px; }
            .slogan { font-size: 18px; }
            .nav-links { flex-wrap: wrap; justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <a href="index.php" class="logo">
                <div class="logo-circle">A</div>
                <div class="logo-text">AUTOMOSCHITTO</div>
            </a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="cars.php">Cars for Sale</a>
                <a href="sell.php">Sell Your Car</a>
                <a href="#contact">Contact</a>
                <a href="admin/login.php" class="admin-btn"><i class="fas fa-shield-alt"></i> Admin</a>
            </div>
        </nav>
        
        <div class="hero">
            <h1>AUTOMOSCHITTO</h1>
            <p class="slogan">A premium way to buy and sell vehicles.</p>
            <div class="cta-buttons">
                <a href="cars.php" class="btn-primary">Buy a Car</a>
                <a href="sell.php" class="btn-secondary">Sell Your Car</a>
            </div>
        </div>
        
        <div class="notice">
            <p><strong>Kindly Note:</strong> At Automoschitto, we value time. We ask that only serious clients contact us.</p>
            <p>No photo seekers or tire kickers.<br>– The Team at Automoschitto</p>
        </div>
        
        <div class="featured-section">
            <h2 class="section-title">Featured Vehicles</h2>
            <div class="cars-grid">
                <?php
                // Check if database has cars
                try {
                    $stmt = $pdo->query("SELECT COUNT(*) as count FROM cars");
                    $count = $stmt->fetch();
                    
                    if ($count['count'] == 0) {
                        echo '<p style="text-align:center; grid-column: 1/-1;">No cars available yet. Please add cars from admin panel.</p>';
                    } else {
                        $stmt = $pdo->query("SELECT * FROM cars ORDER BY id DESC LIMIT 3");
                        while ($car = $stmt->fetch()):
                            $images = json_decode($car['images'], true);
                            $first_image = !empty($images) ? $images[0] : 'https://via.placeholder.com/400x300?text=No+Image';
                ?>
                <div class="car-card">
                    <div class="car-card-img"><img src="<?= htmlspecialchars($first_image) ?>" alt="<?= htmlspecialchars($car['make_model']) ?>"></div>
                    <div class="car-card-info">
                        <div class="car-title"><?= htmlspecialchars($car['make_model']) ?></div>
                        <div class="car-details"><?= $car['year'] ?> • <?= number_format($car['mileage']) ?> KM</div>
                        <div class="car-price">R <?= number_format($car['price'], 0) ?></div>
                        <a href="car-details.php?id=<?= $car['id'] ?>" class="btn-details">View Details →</a>
                    </div>
                </div>
                <?php 
                        endwhile;
                    }
                } catch(PDOException $e) {
                    echo '<p style="text-align:center; grid-column: 1/-1; color: #dc2626; background: #fee2e2; padding: 20px; border-radius: 12px;">';
                    echo 'Database Error: ' . $e->getMessage() . '<br>';
                    echo 'Please make sure you have:<br>';
                    echo '1. Created the database "automoschitto"<br>';
                    echo '2. Run the SQL script to create tables<br>';
                    echo '3. MySQL service is running in XAMPP<br>';
                    echo '</p>';
                }
                ?>
            </div>
        </div>
    </div>
    
    <footer id="contact">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="logo-circle" style="margin-bottom: 16px;">A</div>
                    <p>A premium way to buy and sell vehicles.</p>
                </div>
                <div>
                    <h4>Visit Us</h4>
                    <p><i class="fas fa-map-marker-alt"></i> 16 Gemsbok Street, Lenasia, Johannesburg, Gauteng, South Africa</p>
                    <p style="margin-top: 12px;"><i class="fab fa-whatsapp"></i> <a href="https://wa.me/27783215504" style="color: #d4a373; text-decoration: none;">078 321 5504</a></p>
                </div>
                <div>
                    <h4>Location</h4>
                    <div class="map-container">
                        <iframe src="https://maps.google.com/maps?q=16+Gemsbok+Street+Lenasia+Johannesburg&z=15&output=embed" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
            <div class="copyright">© 2024 AUTOMOSCHITTO. All rights reserved.</div>
        </div>
    </footer>
</body>
</html>