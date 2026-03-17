<?php
require 'db.php';
require 'functions.php';

if (!isset($_GET['id'])) {
    redirectTo('read.php');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Record not found!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = $_POST['item'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];

    if (isValidAmount($price) && isValidAmount($qty)) {
        $total = calculateTotal($price, $qty);

        $sql = "UPDATE transactions SET item=:item, price=:price, qty=:qty, total=:total WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':item' => $item,
            ':price' => $price,
            ':qty' => $qty,
            ':total' => $total,
            ':id' => $id
        ]);
        redirectTo('read.php');
    } else {
        $error = "Price and Quantity must be positive numbers.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Transaction</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: white; padding: 3.5rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); width: 450px; }
        h2 { color: #1c1e21; text-align: center; margin-bottom: 1.5rem; font-size: 28px; }
        label { display: block; margin-top: 1.5rem; font-weight: 600; font-size: 16px; color: #4b4b4b; }
        input { width: 100%; padding: 18px; margin-top: 10px; border: 2px solid #eee; border-radius: 12px; box-sizing: border-box; font-size: 16px; }
        input:focus { border-color: #e67e22; outline: none; }
        button { width: 100%; padding: 18px; background: #e67e22; color: white; border: none; border-radius: 12px; margin-top: 2.5rem; font-weight: bold; font-size: 18px; cursor: pointer; transition: 0.3s; }
        button:hover { background: #d35400; transform: translateY(-2px); }
        .cancel-link { display: block; text-align: center; margin-top: 2rem; color: #888; text-decoration: none; font-size: 15px; }
        .error-msg { color: #e74c3c; background: #ffe5e5; padding: 10px; border-radius: 8px; text-align: center; margin-top: 15px; font-size: 14px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Edit Transaction #<?= $id ?></h2>
    
    <?php if (isset($error)): ?>
        <p class="error-msg"><?= $error ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Item Description</label>
        <input type="text" name="item" value="<?= htmlspecialchars($data['item']) ?>" required>

        <label>Price (PHP)</label>
        <input type="number" step="0.01" name="price" value="<?= $data['price'] ?>" required>

        <label>Quantity</label>
        <input type="number" name="qty" value="<?= $data['qty'] ?>" required>

        <button type="submit">Update Record</button>
    </form>
    <a href="read.php" class="cancel-link">Cancel and Go Back</a>
</div>

</body>
</html>