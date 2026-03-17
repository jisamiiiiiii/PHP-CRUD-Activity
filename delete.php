<?php
require 'db.php';
require 'functions.php'; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {

        $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
        redirectTo('read.php');
    } catch (PDOException $e) {
        die("Error deleting record: " . $e->getMessage());
    }
} else {
  
    redirectTo('read.php');
}
?>