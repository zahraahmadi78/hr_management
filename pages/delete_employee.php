<?php
require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // حذف کارمند
    $query = "DELETE FROM employees WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        header('Location: employees.php?deleted=1');
    } else {
        header('Location: employees.php?error=1');
    }
} else {
    header('Location: employees.php');
}
exit; 