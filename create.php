<?php
require 'db.php';
require 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = $_POST['item'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];

    
    if (isValidAmount($price) && isValidAmount($qty)) {
        
        $total = calculateTotal($price, $qty);

        $sql = "INSERT INTO transactions (item, price, qty, total)
                VALUES (:item, :price, :qty, :total)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':item' => $item,
            ':price' => $price,
            ':qty' => $qty,
            ':total' => $total
        ]);

        redirectTo('read.php'); 
    } else {
    
        die("<body style='font-family:sans-serif; text-align:center; padding-top:50px;'>
                <h3 style='color:red;'>Invalid Input!</h3>
                <p>Price and Quantity must be greater than zero.</p>
                <a href='index.php'>Go Back</a>
             </body>");
    }
}
?>