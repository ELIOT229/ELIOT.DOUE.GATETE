<?php
require_once 'config/database.php';
requireLogin();

// Get total products
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM Product");
$totalProducts = mysqli_fetch_assoc($result)['total'];

// Get total suppliers
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM Supplier");
$totalSuppliers = mysqli_fetch_assoc($result)['total'];

// Get stock aggregation
$query = "SELECT p.name, 
          COALESCE(SUM(se.quantity), 0) AS total_stock_in, 
          COALESCE(SUM(s.quantity), 0) AS total_sold, 
          (COALESCE(SUM(se.quantity), 0) - COALESCE(SUM(s.quantity), 0)) AS remaining_stock 
          FROM Product p 
          LEFT JOIN StockEntry se ON p.id = se.product_id 
          LEFT JOIN Sale s ON p.id = s.product_id 
          GROUP BY p.id";

$stockData = mysqli_query($conn, $query);

// Get low stock alerts (remaining stock <= 5)
$lowStockQuery = "SELECT p.name, 
                  (COALESCE(SUM(se.quantity), 0) - COALESCE(SUM(s.quantity), 0)) AS remaining_stock 
                  FROM Product p 
                  LEFT JOIN StockEntry se ON p.id = se.product_id 
                  LEFT JOIN Sale s ON p.id = s.product_id 
                  GROUP BY p.id 
                  HAVING remaining_stock <= 5";

$lowStockItems = mysqli_query($conn, $lowStockQuery);
$lowStockCount = mysqli_num_rows($lowStockItems);

// Get total available stock
$totalStock = 0;
$result = mysqli_query($conn, "SELECT SUM(quantity) as total FROM StockEntry");
if($row = mysqli_fetch_assoc($result)) {
    $totalStock = $row['total'];
}

// Get total sales
$totalSales = 0;
$result = mysqli_query($conn, "SELECT SUM(quantity) as total FROM Sale");
if($row = mysqli_fetch_assoc($result)) {
    $totalSales = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SmartStock Ltd</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h2>SmartStock Ltd</h2>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="suppliers.php">Suppliers</a></li>
                <li><a href="stock_entries.php">Stock Entries</a></li>
                <li><a href="sales.php">Sales</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h1>Dashboard</h1>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Products</h3>
                <p class="stat-number"><?php echo $totalProducts; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Suppliers</h3>
                <p class="stat-number"><?php echo $totalSuppliers; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Stock Added</h3>
                <p class="stat-number"><?php echo $totalStock; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Stock Sold</h3>
                <p class="stat-number"><?php echo $totalSales; ?></p>
            </div>
            <div class="stat-card low-stock-card">
                <h3>Low Stock Alerts</h3>
                <p class="stat-number <?php echo $lowStockCount > 0 ? 'alert' : ''; ?>">
                    <?php echo $lowStockCount; ?>
                </p>
            </div>
        </div>

        <!-- Low Stock Alert Section -->
        <?php if($lowStockCount > 0): ?>
        <div class="alert-section">
            <h2>⚠️ Low Stock Alert (≤ 5 items remaining)</h2>
            <table class="data-table">
                <thead>
                    <tr><th>Product Name</th><th>Remaining Stock</th></tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($lowStockItems)): ?>
                    <tr class="warning-row">
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['remaining_stock']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- Stock Summary Table -->
        <h2>Stock Summary</h2>
        <table class="data-table">
            <thead>
                <tr><th>Product Name</th><th>Total Stock In</th><th>Total Sold</th><th>Remaining Stock</th></tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($stockData)): ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['total_stock_in']; ?></td>
                    <td><?php echo $row['total_sold']; ?></td>
                    <td class="<?php echo $row['remaining_stock'] <= 5 ? 'low-stock' : ''; ?>">
                        <?php echo $row['remaining_stock']; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>