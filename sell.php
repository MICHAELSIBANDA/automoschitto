<?php require_once 'config/database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sell Your Car - AUTOMOSCHITTO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8f9fa; }
        .container { max-width: 800px; margin: 0 auto; padding: 40px 24px; }
        .form-card { background: white; border-radius: 32px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
        h1 { font-size: 32px; margin-bottom: 8px; }
        .sub { color: #666; margin-bottom: 32px; }
        label { font-weight: 600; display: block; margin: 20px 0 8px; }
        input, select, textarea { width: 100%; padding: 14px; border: 1.5px solid #e2e8f0; border-radius: 16px; font-size: 16px; transition: all 0.2s; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #2d6a4f; box-shadow: 0 0 0 3px rgba(45,106,79,0.1); }
        .image-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin: 16px 0; }
        .image-grid input { padding: 10px; }
        button { background: linear-gradient(135deg, #2d6a4f, #1b4332); color: white; width: 100%; padding: 16px; border: none; border-radius: 60px; font-size: 18px; font-weight: 700; margin-top: 32px; cursor: pointer; }
        .success { background: #d1fae5; color: #065f46; padding: 16px; border-radius: 16px; margin-bottom: 24px; }
        .error { background: #fee2e2; color: #dc2626; padding: 16px; border-radius: 16px; margin-bottom: 24px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #2d6a4f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">← Back to Home</a>
        <div class="form-card">
            <h1>Sell Your Vehicle</h1>
            <p class="sub">Get a premium offer for your car. Upload exactly 5 photos.</p>
            
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $errors = [];
                $make_model = trim($_POST['make_model']);
                $year = intval($_POST['year']);
                $mileage = intval($_POST['mileage']);
                $fuel_type = $_POST['fuel_type'];
                $transmission = $_POST['transmission'];
                $price = floatval($_POST['price']);
                $description = trim($_POST['description']);
                
                if (empty($make_model)) $errors[] = "Make & Model required";
                if ($year < 1900 || $year > 2025) $errors[] = "Invalid year";
                if ($mileage < 0) $errors[] = "Invalid mileage";
                if ($price <= 0) $errors[] = "Invalid price";
                
                $image_paths = [];
                for ($i = 1; $i <= 5; $i++) {
                    if (isset($_FILES["image_$i"]) && $_FILES["image_$i"]['error'] === UPLOAD_ERR_OK) {
                        $upload_dir = 'uploads/seller/';
                        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                        $ext = pathinfo($_FILES["image_$i"]['name'], PATHINFO_EXTENSION);
                        $filename = uniqid() . "_$i.$ext";
                        if (move_uploaded_file($_FILES["image_$i"]['tmp_name'], $upload_dir . $filename)) {
                            $image_paths[] = $upload_dir . $filename;
                        } else {
                            $errors[] = "Failed to upload image $i";
                        }
                    } else {
                        $errors[] = "Please upload exactly 5 images (image $i missing)";
                    }
                }
                
                if (count($image_paths) != 5) $errors[] = "You must upload exactly 5 images";
                
                if (empty($errors)) {
                    $images_json = json_encode($image_paths);
                    $stmt = $pdo->prepare("INSERT INTO seller_submissions (make_model, year, mileage, fuel_type, transmission, price, description, images) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$make_model, $year, $mileage, $fuel_type, $transmission, $price, $description, $images_json]);
                    echo '<div class="success">✅ Thank you! Your submission has been received. We will contact you soon.</div>';
                } else {
                    echo '<div class="error">❌ ' . implode('<br>', $errors) . '</div>';
                }
            }
            ?>
            
            <form method="POST" enctype="multipart/form-data">
                <label>Make & Model *</label>
                <input type="text" name="make_model" required>
                
                <label>Year *</label>
                <input type="number" name="year" min="1980" max="2025" required>
                
                <label>Mileage (KM) *</label>
                <input type="number" name="mileage" min="0" required>
                
                <label>Fuel Type *</label>
                <select name="fuel_type" required><option>Petrol</option><option>Diesel</option><option>Electric</option><option>Hybrid</option></select>
                
                <label>Transmission *</label>
                <select name="transmission" required><option>Manual</option><option>Automatic</option></select>
                
                <label>Price (ZAR) *</label>
                <input type="number" name="price" min="0" step="1000" required>
                
                <label>Description *</label>
                <textarea name="description" rows="4" required></textarea>
                
                <label>Upload 5 Images *</label>
                <div class="image-grid">
                    <input type="file" name="image_1" accept="image/*" required>
                    <input type="file" name="image_2" accept="image/*" required>
                    <input type="file" name="image_3" accept="image/*" required>
                    <input type="file" name="image_4" accept="image/*" required>
                    <input type="file" name="image_5" accept="image/*" required>
                </div>
                
                <button type="submit"><i class="fas fa-paper-plane"></i> Submit Listing</button>
            </form>
        </div>
    </div>
</body>
</html>