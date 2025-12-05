<?php
// Rodel Vincent B. Gamboa
// CYB-201
// December 6 2025

declare(strict_types=1);

// Global tax rate for Snowball Store
$tax_rate = 12;

// Multidimensional array of snowball products
$snowball_products = [
    "Premium Snowball" => ["price" => 50.00, "stock" => 15],
    "Deluxe Snowball Kit" => ["price" => 250.75, "stock" => 8],
    "Snowball Launcher" => ["price" => 350.25, "stock" => 3],
    "Winter Gloves" => ["price" => 120.00, "stock" => 20],
    "Snowball Maker" => ["price" => 75.50, "stock" => 5],
    "Winter Beanie" => ["price" => 95.00, "stock" => 12]
];

// Function to check if reorder is needed
function get_reorder_message(int $stock): string {
    return $stock < 10 ? "Yes" : "No";
}

// Function to calculate total stock value
function get_total_value(float $price, int $quantity): float {
    return $price * $quantity;
}

// Function to calculate tax due
function get_tax_due(float $price, int $quantity, int $tax_rate = 0): float {
    $total_value = get_total_value($price, $quantity);
    return $total_value * ($tax_rate / 100);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snowball Store - Stock Monitor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        .nav {
            background: #3498db;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
            padding: 5px 10px;
        }
        .nav a:hover {
            background: #2980b9;
            border-radius: 3px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #3498db;
            color: white;
            padding: 10px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .yes {
            color: #e74c3c;
            font-weight: bold;
        }
        .no {
            color: #27ae60;
            font-weight: bold;
        }
        .currency {
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #7f8c8d;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Snowball Store Stock Monitoring System</h1>
        
        <!-- Navigation -->
        <div class="nav">
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
            <a href="stock_monitor.php">Stock Monitor</a>
            <a href="reports.php">Reports</a>
        </div>
        
        <!-- Stock Table -->
        <table>
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Stock Level</th>
                    <th>Reorder Needed</th>
                    <th>Total Value (₱)</th>
                    <th>Tax Due (₱)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($snowball_products as $product_name => $data): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product_name); ?></td>
                    <td><?php echo $data['stock']; ?> units</td>
                    <td class="<?php echo get_reorder_message($data['stock']) == 'Yes' ? 'yes' : 'no'; ?>">
                        <?php echo get_reorder_message($data['stock']); ?>
                    </td>
                    <td class="currency">₱<?php echo number_format(get_total_value($data['price'], $data['stock']), 2); ?></td>
                    <td class="currency">₱<?php echo number_format(get_tax_due($data['price'], $data['stock'], $tax_rate), 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <!-- Summary Information -->
        <div style="margin-top: 30px; padding: 15px; background: #ecf0f1; border-radius: 5px;">
            <p><strong>Tax Rate:</strong> <?php echo $tax_rate; ?>%</p>
            <p><strong>Total Products:</strong> <?php echo count($snowball_products); ?></p>
            <p><strong>Note:</strong> Reorder when stock is below 10 units</p>
        </div>
        
        <div class="footer">
            <p>Snowball Store | Developed by Rodel Vincent B. Gamboa</p>
            <p>Last updated: <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
    </div>
</body>
</html>