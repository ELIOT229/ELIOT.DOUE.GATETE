<?php
require_once 'config/database.php';
requireLogin();

// Handle Add Supplier
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_supplier'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    
    $query = "INSERT INTO Supplier (name, contact) VALUES ('$name', '$contact')";
    mysqli_query($conn, $query);
    header("Location: suppliers.php");
    exit();
}

// Handle Update Supplier
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_supplier'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    
    $query = "UPDATE Supplier SET name='$name', contact='$contact' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: suppliers.php");
    exit();
}

// Handle Delete Supplier
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM Supplier WHERE id=$id");
    header("Location: suppliers.php");
    exit();
}

$suppliers = mysqli_query($conn, "SELECT * FROM Supplier ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppliers - SmartStock Ltd</title>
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
        <h1>Supplier Management</h1>
        
        <div class="form-container">
            <h2>Add New Supplier</h2>
            <form method="POST" action="" id="supplierForm">
                <div class="form-group">
                    <label for="name">Supplier Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="contact">Contact Number:</label>
                    <input type="text" id="contact" name="contact" required>
                </div>
                <button type="submit" name="add_supplier" class="btn-submit">Add Supplier</button>
            </form>
        </div>

        <h2>Suppliers List</h2>
        <table class="data-table">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Contact</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($suppliers)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['contact']; ?></td>
                    <td>
                        <button onclick="editSupplier(<?php echo $row['id']; ?>, '<?php echo $row['name']; ?>', '<?php echo $row['contact']; ?>')" class="btn-edit">Edit</button>
                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')" class="btn-delete">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit Supplier</h2>
            <form method="POST" action="">
                <input type="hidden" id="edit_id" name="id">
                <div class="form-group">
                    <label>Supplier Name:</label>
                    <input type="text" id="edit_name" name="name" required>
                </div>
                <div class="form-group">
                    <label>Contact:</label>
                    <input type="text" id="edit_contact" name="contact" required>
                </div>
                <button type="submit" name="update_supplier" class="btn-submit">Update Supplier</button>
            </form>
        </div>
    </div>

    <script src="js/validation.js"></script>
    <script>
        function editSupplier(id, name, contact) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_contact').value = contact;
            document.getElementById('editModal').style.display = 'block';
        }
    </script>
</body>
</html>