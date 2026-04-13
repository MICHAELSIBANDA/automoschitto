<?php
require_once '../config/database.php';
require_once '../config/session.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $make_model = $_POST['make_model'];
    $year = $_POST['year'];
    $mileage = $_POST['mileage'];
    $fuel_type = $_POST['fuel_type'];
    $transmission = $_POST['transmission'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    // Handle 5 images
    $image_paths = [];
    $upload_dir = '../uploads/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    
    for ($i = 1; $i <= 5; $i++) {
        if (isset($_FILES["image_$i"]) && $_FILES["image_$i"]['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES["image_$i"]['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . "_$i." . $ext;
            move_uploaded_file($_FILES["image_$i"]['tmp_name'], $upload_dir . $filename);
            $image_paths[] = 'uploads/' . $filename;
        } else {
            die("Please upload all 5 images");
        }
    }
    
    $images_json = json_encode($image_paths);
    
    $stmt = $pdo->prepare("INSERT INTO cars (make_model, year, mileage, fuel_type, transmission, price, description, images) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$make_model, $year, $mileage, $fuel_type, $transmission, $price, $description, $images_json]);
    
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Car - AUTOMOSCHITTO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f7f9fc; padding: 40px 24px; }
        .form-container { max-width: 800px; margin: 0 auto; background: white; border-radius: 24px; padding: 40px; }
        h1 { margin-bottom: 24px; }
        label { font-weight: 600; display: block; margin: 16px 0 8px; }
        input, select, textarea { width: 100%; padding: 12px; border: 1.5px solid #e2e8f0; border-radius: 12px; font-size: 16px; }
        button { background: #2d6a4f; color: white; padding: 14px; border: none; border-radius: 12px; font-weight: 600; margin-top: 24px; cursor: pointer; width: 100%; }
        .image-row { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin: 16px 0; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #2d6a4f; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-container">
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        <h1>Add New Vehicle</h1>
        <form method="POST" enctype="multipart/form-data">
            <label>Make & Model *</label>
            <input type="text" name="make_model" required>
            
            <label>Year *</label>
            <input type="number" name="year" required>
            
            <label>Mileage (KM) *</label>
            <input type="number" name="mileage" required>
            
            <label>Fuel Type *</label>
            <select name="fuel_type" required>
                <option>Petrol</option><option>Diesel</option><option>Electric</option><option>Hybrid</option>
            </select>
            
            <label>Transmission *</label>
            <select name="transmission" required>
                <option>Manual</option><option>Automatic</option>
            </select>
            
            <label>Price (ZAR) *</label>
            <input type="number" name="price" required>
            
            <label>Description *</label>
            <textarea name="description" rows="4" required></textarea>
            
            <label>Upload 5 Images *</label>
            <div class="image-row">
                <input type="file" name="image_1" accept="image/*" required>
                <input type="file" name="image_2" accept="image/*" required>
                <input type="file" name="image_3" accept="image/*" required>
                <input type="file" name="image_4" accept="image/*" required>
                <input type="file" name="image_5" accept="image/*" required>
            </div>
            
            <button type="submit">Add Car</button>
        </form>
    </div>
</body>
</html>