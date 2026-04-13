<?php
require_once '../config/database.php';
require_once '../config/session.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM cars WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: dashboard.php');
    exit;
}

// Get all cars
$stmt = $pdo->query("SELECT * FROM cars ORDER BY id DESC");
$cars = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AUTOMOSCHITTO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f7f9fc; }
        .container { max-width: 1400px; margin: 0 auto; padding: 40px 24px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px; }
        h1 { font-size: 32px; font-weight: 700; background: linear-gradient(135deg, #2d6a4f, #d4a373); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .btn-add { background: #2d6a4f; color: white; padding: 12px 24px; border-radius: 40px; text-decoration: none; font-weight: 600; display: inline-block; transition: background 0.2s; }
        .btn-add:hover { background: #1b4332; }
        .logout { 
            background: #dc2626; 
            color: white; 
            padding: 12px 24px; 
            border-radius: 40px; 
            text-decoration: none; 
            font-weight: 600; 
            margin-left: 12px;
            display: inline-block;
            transition: background 0.2s;
        }
        .logout:hover { background: #b91c1c; }
        .table-container { overflow-x: auto; background: white; border-radius: 20px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 16px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f1f5f9; font-weight: 600; }
        .edit-btn, .delete-btn { padding: 6px 12px; border-radius: 20px; text-decoration: none; font-size: 14px; display: inline-block; margin: 0 4px; }
        .edit-btn { background: #e2e8f0; color: #1a2e1a; }
        .delete-btn { background: #fee2e2; color: #dc2626; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 20px; border-radius: 16px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .stat-number { font-size: 36px; font-weight: 800; color: #2d6a4f; }
        .view-site { 
            background: #6b7280; 
            color: white; 
            padding: 12px 24px; 
            border-radius: 40px; 
            text-decoration: none; 
            font-weight: 600; 
            display: inline-block;
            transition: background 0.2s;
        }
        .view-site:hover { background: #4b5563; }
        @media (max-width: 768px) { th, td { padding: 8px; font-size: 14px; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Admin Dashboard</h1>
            <div>
                <a href="../index.php" class="view-site">← View Site</a>
                <a href="add-car.php" class="btn-add">+ Add New Car</a>
                <a href="logout.php" class="logout">Logout</a>
            </div>
        </div>
        
        <div class="stats">
            <div class="stat-card"><div class="stat-number"><?= count($cars) ?></div><div>Total Cars</div></div>
            <div class="stat-card"><div class="stat-number"><?= date('Y') ?></div><div>Current Year</div></div>
            <div class="stat-card"><div class="stat-number"><?= date('F j, Y') ?></div><div>Today's Date</div></div>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr><th>ID</th><th>Make & Model</th><th>Year</th><th>Mileage</th><th>Price</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($cars as $car): ?>
                    <tr>
                        <td><?= $car['id'] ?></td>
                        <td><?= htmlspecialchars($car['make_model']) ?></td>
                        <td><?= $car['year'] ?></td>
                        <td><?= number_format($car['mileage']) ?> KM</td>
                        <td>R <?= number_format($car['price'], 0) ?></td>
                        <td>
                            <a href="edit-car.php?id=<?= $car['id'] ?>" class="edit-btn">Edit</a>
                            <a href="?delete=<?= $car['id'] ?>" onclick="return confirm('Delete this car permanently?')" class="delete-btn">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (count($cars) == 0): ?>
                    <tr><td colspan="6" style="text-align: center; padding: 40px;">No cars found. Click "Add New Car" to get started.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>