<?php
include 'db.php';

// Fetch all products
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Inventory Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f8f9fa; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ccc; text-align: center; }
        th { background-color: #007bff; color: white; }
        .low-stock { background-color: #f8d7da; color: #721c24; }
        .btn { text-decoration: none; padding: 6px 12px; border-radius: 4px; color: white; }
        .add { background: #28a745; }
        .edit { background: #007bff; }
        .delete { background: #dc3545; }
    </style>
</head>
<body>
    <h1>Product Inventory Management</h1>
    <a href="create.php" class="btn add">+ Add New Product</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price ($)</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $lowStock = $row['quantity'] < 10 ? "low-stock" : "";
                echo "<tr class='{$lowStock}'>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['category']}</td>
                    <td>{$row['price']}</td>
                    <td>{$row['quantity']}</td>
                    <td>" . ($row['quantity'] < 10 ? "Low Stock" : "OK") . "</td>
                    <td>
                        <a href='update.php?id={$row['id']}' class='btn edit'>Edit</a>
                        <a href='delete.php?id={$row['id']}' class='btn delete' onclick=\"return confirm('Delete this product?');\">Delete</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No products found</td></tr>";
        }
        ?>
    </table>
</body>
</html>
