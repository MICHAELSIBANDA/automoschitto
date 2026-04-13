<?php
require_once __DIR__ . '/config/database.php';
$id = $_GET['id'] ?? 0;
try {
    $stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
    $stmt->execute([$id]);
    $car = $stmt->fetch();
    if (!$car) { 
        header('Location: cars.php'); 
        exit; 
    }
} catch(PDOException $e) {
    die("Database error: " . $e->getMessage());
}
$images = json_decode($car['images'], true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($car['make_model']) ?> - AUTOMOSCHITTO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8f9fa; }
        .container { max-width: 1280px; margin: 0 auto; padding: 24px; }
        .gallery { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px; margin: 32px 0; }
        .gallery img { width: 100%; height: 150px; object-fit: cover; border-radius: 16px; cursor: pointer; }
        .main-image { width: 100%; height: 450px; object-fit: cover; border-radius: 24px; margin-bottom: 16px; }
        .details-card { background: white; border-radius: 24px; padding: 32px; margin-top: 24px; }
        .price { font-size: 42px; font-weight: 800; color: #2d6a4f; margin: 16px 0; }
        .specs-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; margin: 24px 0; }
        .spec-item { padding: 12px; background: #f1f5f9; border-radius: 12px; }
        .spec-label { font-size: 12px; color: #666; text-transform: uppercase; }
        .spec-value { font-size: 18px; font-weight: 600; margin-top: 4px; }
        .btn-whatsapp { background: #25D366; color: white; padding: 16px 32px; border: none; border-radius: 60px; font-size: 18px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 12px; text-decoration: none; }
        .btn-whatsapp:hover { background: #128C7E; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #2d6a4f; text-decoration: none; font-weight: 500; }
        @media (max-width: 768px) { .main-image { height: 250px; } .price { font-size: 32px; } }
    </style>
</head>
<body>
    <div class="container">
        <a href="cars.php" class="back-link">← Back to Cars</a>
        <img id="mainImage" class="main-image" src="<?= htmlspecialchars($images[0] ?? 'https://via.placeholder.com/800x450') ?>" alt="<?= htmlspecialchars($car['make_model']) ?>">
        <div class="gallery">
            <?php foreach ($images as $img): ?>
                <img src="<?= htmlspecialchars($img) ?>" onclick="document.getElementById('mainImage').src='<?= htmlspecialchars($img) ?>'" alt="Gallery image">
            <?php endforeach; ?>
        </div>
        
        <div class="details-card">
            <h1><?= htmlspecialchars($car['make_model']) ?></h1>
            <div class="price">R <?= number_format($car['price'], 0) ?></div>
            
            <div class="specs-grid">
                <div class="spec-item"><div class="spec-label">Year</div><div class="spec-value"><?= $car['year'] ?></div></div>
                <div class="spec-item"><div class="spec-label">Mileage</div><div class="spec-value"><?= number_format($car['mileage']) ?> KM</div></div>
                <div class="spec-item"><div class="spec-label">Fuel Type</div><div class="spec-value"><?= $car['fuel_type'] ?></div></div>
                <div class="spec-item"><div class="spec-label">Transmission</div><div class="spec-value"><?= $car['transmission'] ?></div></div>
            </div>
            
            <div style="margin: 24px 0;"><h3>Description</h3><p style="margin-top: 8px; line-height: 1.6;"><?= nl2br(htmlspecialchars($car['description'])) ?></p></div>
            
            <a href="#" class="btn-whatsapp" onclick="sendWhatsApp(event)">
                <i class="fab fa-whatsapp fa-2x"></i> Buy Now via WhatsApp
            </a>
        </div>
    </div>
    <script>
        function sendWhatsApp(event) {
            event.preventDefault();
            const carName = "<?= htmlspecialchars($car['make_model']) ?>";
            const year = "<?= $car['year'] ?>";
            const km = "<?= number_format($car['mileage']) ?>";
            const fuel = "<?= $car['fuel_type'] ?>";
            const trans = "<?= $car['transmission'] ?>";
            const price = "<?= number_format($car['price'], 0) ?>";
            const message = `Hi Thato from Automoschittos,%0AI am willing to buy this car,%0A${carName}%0A${year} Model%0A${km} KM%0A${fuel}%0A${trans}%0AR${price}`;
            window.open(`https://wa.me/27783215504?text=${message}`, '_blank');
        }
    </script>
</body>
</html>