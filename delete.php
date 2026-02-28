<?php
require_once 'database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    
    if ($stmt->execute([$id])) {
        header("Location: index.php?msg=deleted");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}