<?php
require_once 'config/database.php';
requireLogin();

// Handle Add Stock Entry
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_stock'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    
    $query = "INSERT INTO StockEntry (product_id, quantity, date) VALUES ($product_id, $quantity, '$date')";
    mysqli_query($conn, $query);
    header("Location: stock_entries.php");
    exit();
}

// Handle Delete Stock Entry
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM StockEntry WHERE id=$id");
    header("Location: stock_entries.php");
    exit();
}

// Fetch stock entries with product names
$query = "SELECT se.*, p.name as product_name FROM StockEntry se JOIN Product p ON se.product_id = p.id ORDER BY se.date DESC";
$stockEntries = mysqli_query($conn, $query);

// Fetch products for dropdown
$products = mysqli_query($conn, "SELECT * FROM Product");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Entries - SmartStock Ltd</title>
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
        <h1>Stock Entry Management</h1>
        
        <div class="form-container">
            <h2>Add Stock Entry</h2>
            <form method="POST" action="" id="stockForm">
                <div class="form-group">
                    <label for="product_id">Product:</label>
                    <select id="product_id" name="product_id" required>
                        <option value="">Select Product</option>
                        <?php while($prod = mysqli_fetch_assoc($products)): ?>
                        <option value="<?php echo $prod['id']; ?>"><?php echo $prod['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" required min="1">
                </div>
                <div class="form-group">
                    <label for="date">Date:</label>
                    <input type="date" id="date" name="date" required>
                </div>
                <button type="submit" name="add_stock" class="btn-submit">Add Stock</button>
            </form>
        </div>

        <h2>Stock Entries List</h2>
        
        <!-- Date Filter -->
        <div class="filter-container">
            <label>Filter by date range:</label>
            <input type="date" id="startDate" placeholder="Start Date">
            <input type="date" id="endDate" placeholder="End Date">
            <button onclick="filterByDate()" class="btn-filter">Filter</button>
            <button onclick="resetFilter()" class="btn-reset">Reset</button>
        </div>

        <table class="data-table" id="stockTable">
            <thead>
                <tr><th>ID</th><th>Product</th><th>Quantity</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($stockEntries)): ?>
                <tr data-date="<?php echo $row['date']; ?>">
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['date']; ?></td>
                    <td>
                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')" class="btn-delete">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script>
        function filterByDate() {
            let startDate = document.getElementById('startDate').value;
            let endDate = document.getElementById('endDate').value;
            let rows = document.querySelectorAll('#stockTable tbody tr');
            
            rows.forEach(row => {
                let rowDate = row.getAttribute('data-date');
                if (startDate && rowDate < startDate) {
                    row.style.display = 'none';
                } else if (endDate && rowDate > endDate) {
                    row.style.display = 'none';
                } else {
                    row.style.display = '';
                }
            });
        }
        
        function resetFilter() {
            document.getElementById('startDate').value = '';
            document.getElementById('endDate').value = '';
            let rows = document.querySelectorAll('#stockTable tbody tr');
            rows.forEach(row => row.style.display = '');
        }
    </script>
    <script src="js/validation.js"></script>
</body>
</html>