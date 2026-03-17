<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Transaction</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: white; padding: 3rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); width: 450px; } /* Wider card */
        h2 { color: #1c1e21; text-align: center; margin-bottom: 2rem; font-size: 28px; }
        label { display: block; margin-top: 1.5rem; font-weight: 600; font-size: 16px; color: #4b4b4b; }
        input { width: 100%; padding: 15px; margin-top: 8px; border: 2px solid #eee; border-radius: 12px; box-sizing: border-box; font-size: 16px; transition: border 0.3s; }
        input:focus { border-color: #007bff; outline: none; }
        button { width: 100%; padding: 18px; background: #007bff; color: white; border: none; border-radius: 12px; margin-top: 2.5rem; font-weight: bold; font-size: 18px; cursor: pointer; transition: 0.3s; }
        button:hover { background: #0056b3; transform: translateY(-2px); }
        .footer-link { display: block; text-align: center; margin-top: 2rem; color: #007bff; text-decoration: none; font-size: 15px; font-weight: 500; }
    </style>
</head>
<body>
<div class="card">
    <h2>New Transaction</h2>
    <form method="post" action="create.php">
        <label>Item Description</label>
        <input type="text" name="item" placeholder="Enter item name" required>
        <label>Price (PHP)</label>
        <input type="number" step="0.01" name="price" placeholder="0.00" required>
        <label>Quantity</label>
        <input type="number" name="qty" placeholder="1" required>
        <button type="submit">Save Transaction</button>
    </form>
    <a href="read.php" class="footer-link">View All Records →</a>
</div>
</body>
</html>