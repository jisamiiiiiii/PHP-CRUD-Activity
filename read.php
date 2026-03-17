<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; padding: 60px 20px; margin: 0; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        h2 { font-size: 32px; color: #1c1e21; }
        .add-btn { background: #007bff; color: white; text-decoration: none; padding: 15px 30px; border-radius: 12px; font-weight: bold; font-size: 16px; transition: 0.3s; }
        .add-btn:hover { background: #1a5798; box-shadow: 0 5px 15px rgba(0,123,255,0.3); }
        
        table { width: 100%; border-collapse: collapse; }
        th { background: #fdfdfd; color: #888; text-transform: uppercase; letter-spacing: 1px; font-size: 13px; text-align: left; padding: 20px; border-bottom: 2px solid #f0f0f0; }
        td { padding: 25px 20px; border-bottom: 1px solid #f7f7f7; color: #333; font-size: 17px; }
        tr:hover { background-color: #fafafa; }
        .total-cell { font-weight: 700; color: #289d59; font-size: 19px; }
        .action-links a { text-decoration: none; font-weight: 600; margin-right: 15px; padding: 8px 12px; border-radius: 8px; }
        .edit { background: #fff4e5; color: #d4731f; }
        .delete { background: #ffe5e5; color: #e74c3c; }
    </style>
</head>
<body> <div class="container">
    <div class="header">
        <h2>Transaction History</h2>
        <a href="index.php" class="add-btn">+ Add New</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Item</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['item']) ?></td>
                <td>₱<?= number_format($row['price'], 2) ?></td>
                <td><?= $row['qty'] ?></td>
                <td class="total-cell">₱<?= number_format($row['total'], 2) ?></td>
                <td class="action-links">
                    <a href="update.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
                    
                    <a href="delete.php?id=<?= $row['id'] ?>" 
                       class="delete" 
                       onclick="return confirm(' Are you sure? This transaction will be permanently removed.')">
                       Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>