<?php
require_once __DIR__ . '/config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cars for Sale - AUTOMOSCHITTO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8f9fa; }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 24px 0; flex-wrap: wrap; gap: 20px; }
        .logo-circle { width: 50px; height: 50px; background: linear-gradient(135deg, #2d6a4f, #1b4332); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; font-weight: 800; }
        .logo-text { font-size: 24px; font-weight: 800; }
        .nav-links { display: flex; gap: 32px; }
        .nav-links a { text-decoration: none; color: #1a2e1a; font-weight: 500; }
        .filter-bar { background: white; padding: 20px; border-radius: 20px; margin: 24px 0; display: flex; gap: 16px; flex-wrap: wrap; align-items: center; }
        .filter-bar input, .filter-bar select { padding: 10px 16px; border: 1.5px solid #e2e8f0; border-radius: 40px; flex: 1; min-width: 120px; }
        .filter-bar button { background: #2d6a4f; color: white; border: none; padding: 10px 24px; border-radius: 40px; cursor: pointer; font-weight: 600; }
        .cars-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 32px; margin: 40px 0; }
        .car-card { background: white; border-radius: 24px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.08); transition: transform 0.2s; }
        .car-card:hover { transform: translateY(-5px); }
        .car-card-img { height: 220px; }
        .car-card-img img { width: 100%; height: 100%; object-fit: cover; }
        .car-card-info { padding: 20px; }
        .car-title { font-size: 20px; font-weight: 700; }
        .car-specs { display: flex; gap: 12px; color: #666; font-size: 13px; margin: 12px 0; flex-wrap: wrap; }
        .car-price { font-size: 26px; font-weight: 800; color: #2d6a4f; margin: 12px 0; }
        .btn-details { background: #1a2e1a; color: white; padding: 12px; border-radius: 40px; text-align: center; text-decoration: none; display: block; font-weight: 600; }
        .back-link { display: inline-block; margin: 20px 0; color: #2d6a4f; text-decoration: none; font-weight: 500; }
        @media (max-width: 768px) { .navbar { flex-direction: column; } }
    </style>
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div style="display:flex; align-items:center; gap:12px;"><div class="logo-circle">A</div><div class="logo-text">AUTOMOSCHITTO</div></div>
            <div class="nav-links"><a href="index.php">Home</a><a href="cars.php">Cars for Sale</a><a href="sell.php">Sell Your Car</a><a href="index.php#contact">Contact</a></div>
        </nav>
        
        <a href="index.php" class="back-link">← Back to Home</a>
        
        <div class="filter-bar">
            <input type="text" id="searchInput" placeholder="Search make/model...">
            <select id="fuelFilter"><option value="">All Fuel</option><option>Petrol</option><option>Diesel</option><option>Electric</option><option>Hybrid</option></select>
            <select id="transFilter"><option value="">All Transmission</option><option>Manual</option><option>Automatic</option></select>
            <button onclick="filterCars()">Search</button>
        </div>
        
        <div class="cars-grid" id="carsGrid">
            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM cars ORDER BY id DESC");
                while ($car = $stmt->fetch()):
                    $images = json_decode($car['images'], true);
            ?>
            <div class="car-card" data-make="<?= strtolower(htmlspecialchars($car['make_model'])) ?>" data-fuel="<?= $car['fuel_type'] ?>" data-trans="<?= $car['transmission'] ?>">
                <div class="car-card-img"><img src="<?= htmlspecialchars($images[0] ?? 'https://via.placeholder.com/400x300') ?>" alt="<?= htmlspecialchars($car['make_model']) ?>"></div>
                <div class="car-card-info">
                    <div class="car-title"><?= htmlspecialchars($car['make_model']) ?></div>
                    <div class="car-specs"><span><?= $car['year'] ?></span><span><?= number_format($car['mileage']) ?> KM</span><span><?= $car['fuel_type'] ?></span><span><?= $car['transmission'] ?></span></div>
                    <div class="car-price">R <?= number_format($car['price'], 0) ?></div>
                    <a href="car-details.php?id=<?= $car['id'] ?>" class="btn-details">View Details →</a>
                </div>
            </div>
            <?php 
                endwhile;
            } catch(PDOException $e) {
                echo '<p style="text-align:center; color:#dc2626;">Please run the SQL setup first. Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
            }
            ?>
        </div>
    </div>
    <script>
        function filterCars() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            const fuel = document.getElementById('fuelFilter').value;
            const trans = document.getElementById('transFilter').value;
            const cards = document.querySelectorAll('.car-card');
            cards.forEach(card => {
                const make = card.getAttribute('data-make');
                const carFuel = card.getAttribute('data-fuel');
                const carTrans = card.getAttribute('data-trans');
                let match = true;
                if(search && !make.includes(search)) match = false;
                if(fuel && carFuel !== fuel) match = false;
                if(trans && carTrans !== trans) match = false;
                card.style.display = match ? 'block' : 'none';
            });
        }
    </script>
</body>
</html>