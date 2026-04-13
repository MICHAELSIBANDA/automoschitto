<?php
require_once '../config/database.php';
require_once '../config/session.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch();
if (!$car) {
    header('Location: dashboard.php');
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
    
    $images = json_decode($car['images'], true);
    $upload_dir = '../uploads/';
    
    for ($i = 1; $i <= 5; $i++) {
        if (isset($_FILES["image_$i"]) && $_FILES["image_$i"]['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES["image_$i"]['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . "_$i.$ext";
            move_uploaded_file($_FILES["image_$i"]['tmp_name'], $upload_dir . $filename);
            $images[$i-1] = 'uploads/' . $filename;
        }
    }
    $images_json = json_encode($images);
    
    $stmt = $pdo->prepare("UPDATE cars SET make_model=?, year=?, mileage=?, fuel_type=?, transmission=?, price=?, description=?, images=? WHERE id=?");
    $stmt->execute([$make_model, $year, $mileage, $fuel_type, $transmission, $price, $description, $images_json, $id]);
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Car - AUTOMOSCHITTO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f7f9fc; padding: 40px 24px; }
        .form-container { max-width: 800px; margin: 0 auto; background: white; border-radius: 24px; padding: 40px; }
        h1 { margin-bottom: 24px; }
        label { font-weight: 600; display: block; margin: 16px 0 8px; }
        input, select, textarea { width: 100%; padding: 12px; border: 1.5px solid #e2e8f0; border-radius: 12px; }
        button { background: #2d6a4f; color: white; padding: 14px; border: none; border-radius: 12px; font-weight: 600; margin-top: 24px; cursor: pointer; width: 100%; }
        .image-row { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin: 16px 0; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #2d6a4f; text-decoration: none; }
        .note { background: #fef3c7; padding: 12px; border-radius: 8px; margin: 16px 0; font-size: 14px; }
    </style>
</head>
<body>
    <div class="form-container">
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        <h1>Edit Vehicle</h1>
        <div class="note">💡 Tip: Leave image fields empty to keep current images</div>
        <form method="POST" enctype="multipart/form-data">
            <label>Make & Model</label>
            <input type="text" name="make_model" value="<?= htmlspecialchars($car['make_model']) ?>" required>
            
            <label>Year</label>
            <input type="number" name="year" value="<?= $car['year'] ?>" required>
            
            <label>Mileage (KM)</label>
            <input type="number" name="mileage" value="<?= $car['mileage'] ?>" required>
            
            <label>Fuel Type</label>
            <select name="fuel_type" required>
                <option <?= $car['fuel_type']=='Petrol'?'selected':''?>>Petrol</option>
                <option <?= $car['fuel_type']=='Diesel'?'selected':''?>>Diesel</option>
                <option <?= $car['fuel_type']=='Electric'?'selected':''?>>Electric</option>
                <option <?= $car['fuel_type']=='Hybrid'?'selected':''?>>Hybrid</option>
            </select>
            
            <label>Transmission</label>
            <select name="transmission" required>
                <option <?= $car['transmission']=='Manual'?'selected':''?>>Manual</option>
                <option <?= $car['transmission']=='Automatic'?'selected':''?>>Automatic</option>
            </select>
            
            <label>Price (ZAR)</label>
            <input type="number" name="price" value="<?= $car['price'] ?>" required>
            
            <label>Description</label>
            <textarea name="description" rows="4" required><?= htmlspecialchars($car['description']) ?></textarea>
            
            <label>Upload 5 Images (optional - leave empty to keep current)</label>
            <div class="image-row">
                <input type="file" name="image_1" accept="image/*">
                <input type="file" name="image_2" accept="image/*">
                <input type="file" name="image_3" accept="image/*">
                <input type="file" name="image_4" accept="image/*">
                <input type="file" name="image_5" accept="image/*">
            </div>
            
            <button type="submit">Update Car</button>
        </form>
    </div>
</body>
</html>