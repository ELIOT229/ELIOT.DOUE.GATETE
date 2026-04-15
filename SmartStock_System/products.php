<?php
require_once 'config/database.php';
requireLogin();

// Handle Add Product
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $supplier_id = intval($_POST['supplier_id']);
    
    $query = "INSERT INTO Product (name, price, supplier_id) VALUES ('$name', $price, $supplier_id)";
    mysqli_query($conn, $query);
    header("Location: products.php");
    exit();
}

// Handle Update Product
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_product'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $supplier_id = intval($_POST['supplier_id']);
    
    $query = "UPDATE Product SET name='$name', price=$price, supplier_id=$supplier_id WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: products.php");
    exit();
}

// Handle Delete Product
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM Product WHERE id=$id");
    header("Location: products.php");
    exit();
}

// Fetch products with supplier names
$query = "SELECT p.*, s.name as supplier_name FROM Product p LEFT JOIN Supplier s ON p.supplier_id = s.id ORDER BY p.id DESC";
$products = mysqli_query($conn, $query);

// Fetch suppliers for dropdown
$suppliers = mysqli_query($conn, "SELECT * FROM Supplier");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - SmartStock Ltd</title>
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
        <h1>Product Management</h1>
        
        <!-- Add Product Form -->
        <div class="form-container">
            <h2>Add New Product</h2>
            <form method="POST" action="" id="productForm">
                <div class="form-group">
                    <label for="name">Product Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="price">Price (RWF):</label>
                    <input type="number" id="price" name="price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="supplier_id">Supplier:</label>
                    <select id="supplier_id" name="supplier_id" required>
                        <option value="">Select Supplier</option>
                        <?php while($sup = mysqli_fetch_assoc($suppliers)): ?>
                        <option value="<?php echo $sup['id']; ?>"><?php echo $sup['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit" name="add_product" class="btn-submit">Add Product</button>
            </form>
        </div>

        <!-- Products List -->
        <h2>Products List</h2>
        
        <!-- Search Bar -->
        <div class="search-container">
            <input type="text" id="searchInput" placeholder="Search product by name..." class="search-input">
        </div>
        
        <table class="data-table" id="productTable">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Price (RWF)</th><th>Supplier</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($products)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td class="product-name"><?php echo $row['name']; ?></td>
                    <td><?php echo number_format($row['price'], 2); ?></td>
                    <td><?php echo $row['supplier_name']; ?></td>
                    <td>
                        <button onclick="editProduct(<?php echo $row['id']; ?>, '<?php echo $row['name']; ?>', <?php echo $row['price']; ?>, <?php echo $row['supplier_id']; ?>)" class="btn-edit">Edit</button>
                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')" class="btn-delete">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Edit Product Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit Product</h2>
            <form method="POST" action="">
                <input type="hidden" id="edit_id" name="id">
                <div class="form-group">
                    <label>Product Name:</label>
                    <input type="text" id="edit_name" name="name" required>
                </div>
                <div class="form-group">
                    <label>Price (RWF):</label>
                    <input type="number" id="edit_price" name="price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Supplier:</label>
                    <select id="edit_supplier_id" name="supplier_id" required>
                        <?php 
                        $suppliers2 = mysqli_query($conn, "SELECT * FROM Supplier");
                        while($sup = mysqli_fetch_assoc($suppliers2)): 
                        ?>
                        <option value="<?php echo $sup['id']; ?>"><?php echo $sup['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <button type="submit" name="update_product" class="btn-submit">Update Product</button>
            </form>
        </div>
    </div>

    <script src="js/validation.js"></script>
    <script>
        function editProduct(id, name, price, supplierId) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_supplier_id').value = supplierId;
            document.getElementById('editModal').style.display = 'block';
        }
        
        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#productTable tbody tr');
            
            rows.forEach(row => {
                let productName = row.querySelector('.product-name').textContent.toLowerCase();
                if(productName.indexOf(filter) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>